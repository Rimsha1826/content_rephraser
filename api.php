<?php
/**
 * ============================================
 * AI CONTENT REPHRASER - BACKEND API
 * ============================================
 * 
 * This file handles:
 * 1. AJAX requests from frontend
 * 2. Gemini API integration
 * 3. Security & validation
 * 4. Error handling
 */

// ============================================
// INITIALIZATION
// ============================================

// Set JSON response header
header('Content-Type: application/json; charset=utf-8');

// Include configuration
require_once 'config.php';

// Enable error reporting (development only)
if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// ============================================
// SESSION SECURITY
// ============================================

// Start session for rate limiting
session_start([
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
]);

// ============================================
// CORS AND SECURITY HEADERS
// ============================================

// Initialize CORS headers
initializeCORS();

// Additional security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// ============================================
// RATE LIMITING
// ============================================

class RateLimiter {
    private $limit;
    private $window;
    private $key;
    
    public function __construct($limit = 10, $window = 60) {
        $this->limit = $limit;
        $this->window = $window;
        $this->key = $this->getClientIdentifier();
    }
    
    /**
     * Get unique client identifier
     */
    private function getClientIdentifier() {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? 
              $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 
              $_SERVER['REMOTE_ADDR'] ?? 
              'unknown';
        
        return 'rate_limit_' . md5($ip . date('Y-m-d H:i'));
    }
    
    /**
     * Check if request is allowed
     */
    public function isAllowed() {
        if (!isset($_SESSION[$this->key])) {
            $_SESSION[$this->key] = 0;
        }
        
        $_SESSION[$this->key]++;
        
        return $_SESSION[$this->key] <= $this->limit;
    }
    
    /**
     * Get remaining requests
     */
    public function getRemaining() {
        $count = $_SESSION[$this->key] ?? 0;
        return max(0, $this->limit - $count);
    }
}

// ============================================
// MAIN API HANDLER
// ============================================

class ContentRephraser {
    private $apiKey;
    private $apiUrl;
    private $model;
    private $timeout;
    private $maxLength;
    private $rateLimiter;
    
    public function __construct() {
        $this->apiKey = GEMINI_API_KEY;
        $this->apiUrl = GEMINI_API_URL;
       
        $this->timeout = API_TIMEOUT;
        $this->maxLength = MAX_TEXT_LENGTH;
        $this->rateLimiter = new RateLimiter(RATE_LIMIT_REQUESTS, RATE_LIMIT_WINDOW);
    }
    
    /**
     * MAIN PROCESS - Handle API requests
     */
    public function process() {
        debugLog('API request received', $_SERVER['REQUEST_METHOD']);
        
        // Check request method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->error('Invalid request method. Use POST.', 400);
        }
        
        // Check API configuration
        if (!isApiConfigured()) {
            return $this->error(
                'API key not configured. Please add your Gemini API key to config.php',
                500
            );
        }
        
        // Check rate limit
        if (!$this->rateLimiter->isAllowed()) {
            return $this->error(
                'Rate limit exceeded. Maximum ' . RATE_LIMIT_REQUESTS . 
                ' requests per minute allowed.',
                429
            );
        }
        
        // Get request data
        $input = $this->getInput();
        
        if (!$input) {
            return $this->error('Invalid request format.', 400);
        }
        
        // Validate input
        $validation = $this->validate($input);
        if (!$validation['valid']) {
            return $this->error($validation['message'], 400);
        }
        
        // Handle rephrase action
        if ($input['action'] === 'rephrase') {
            return $this->rephrase($input['text'], $input['tone']);
        }
        
        return $this->error('Unknown action.', 400);
    }
    
    /**
     * Get JSON input from request
     */
    private function getInput() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            debugLog('JSON decode error', json_last_error_msg());
            return null;
        }
        
        return $data;
    }
    
    /**
     * Validate input data
     */
    private function validate($input) {
        // Check required fields
        if (empty($input['action'])) {
            return ['valid' => false, 'message' => 'Action is required.'];
        }
        
        if (empty($input['text'])) {
            return ['valid' => false, 'message' => 'Text is required.'];
        }
        
        $text = $input['text'];
        
        // Sanitize text
        $text = stripslashes($text);
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        
        // Check text length
        if (strlen($text) > $this->maxLength) {
            return [
                'valid' => false,
                'message' => "Text exceeds maximum length of {$this->maxLength} characters."
            ];
        }
        
        if (strlen(trim($text)) < 10) {
            return ['valid' => false, 'message' => 'Text must be at least 10 characters long.'];
        }
        
        // Validate tone
        $validTones = ['formal', 'casual', 'professional', 'academic'];
        $tone = $input['tone'] ?? 'formal';
        
        if (!in_array($tone, $validTones)) {
            return ['valid' => false, 'message' => 'Invalid tone selected.'];
        }
        
        return ['valid' => true];
    }
    
    /**
     * Main rephrase function
     */
    private function rephrase($text, $tone) {
        debugLog('Starting rephrase', ['tone' => $tone, 'length' => strlen($text)]);
        
        try {
            // Build prompt
            $prompt = $this->buildPrompt($text, $tone);
            
            // Call Gemini API
            $response = $this->callGeminiAPI($prompt);
            
            if (!$response['success']) {
                return $this->error($response['message'], 500);
            }
            
            // Extract rephrased text
            $rephrasedText = $this->extractResponse($response['data']);
            
            // Validate response
            if (empty($rephrasedText)) {
                return $this->error('Failed to generate rephrased content.', 500);
            }
            
            debugLog('Rephrase completed successfully');
            
            return $this->success([
                'rephrased_text' => $rephrasedText,
                'original_length' => strlen($text),
                'rephrased_length' => strlen($rephrasedText),
            ]);
        } catch (Exception $e) {
            debugLog('Rephrase error', $e->getMessage());
            return $this->error('An error occurred during processing: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Build AI prompt for rephrasing
     */
    private function buildPrompt($text, $tone) {
        $tonePrompt = getTonePrompt($tone);
        
        $prompt = <<<PROMPT
You are an expert content writer and editor. Your task is to rephrase the following text while maintaining its original meaning and message.

{$tonePrompt}

Guidelines:
- Keep the same number of paragraphs
- Improve clarity and flow
- Use better vocabulary where appropriate
- Maintain the original intent and key points
- Make it more engaging and professional
- Do not add new information

Original Text:
{$text}

Please provide only the rephrased text without any explanation or additional comments.
PROMPT;

        return $prompt;
    }
    
    /**
     * Call Gemini API
     */
    private function callGeminiAPI($prompt) {
        debugLog('Calling Gemini API');
        
        // Prepare request data
        $requestData = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 4096,
            ]
        ];
        
        // Prepare cURL request
        $url = $this->apiUrl . '?key=' . urlencode($this->apiKey);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($requestData),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Handle cURL errors
        if ($curlError) {
            debugLog('cURL error', $curlError);
            return [
                'success' => false,
                'message' => 'Failed to connect to API: ' . $curlError
            ];
        }
        
        // Decode response
        $data = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            debugLog('JSON decode error', json_last_error_msg());
            return [
                'success' => false,
                'message' => 'Invalid API response format'
            ];
        }
        
        // Check HTTP status
        if ($httpCode !== 200) {
            $errorMessage = $data['error']['message'] ?? 'Unknown API error';
            debugLog('API error', ['code' => $httpCode, 'message' => $errorMessage]);
            
            return [
                'success' => false,
                'message' => 'API Error: ' . $errorMessage
            ];
        }
        
        // Check for API errors in response
        if (isset($data['error'])) {
            debugLog('API returned error', $data['error']);
            return [
                'success' => false,
                'message' => 'API Error: ' . ($data['error']['message'] ?? 'Unknown error')
            ];
        }
        
        debugLog('API response received successfully');
        
        return [
            'success' => true,
            'data' => $data
        ];
    }
    
    /**
     * Extract rephrased text from API response
     */
    private function extractResponse($apiResponse) {
        // Navigate through API response structure
        if (isset($apiResponse['candidates'][0]['content']['parts'][0]['text'])) {
            $text = $apiResponse['candidates'][0]['content']['parts'][0]['text'];
            
            // Clean up text
            $text = trim($text);
            $text = htmlspecialchars_decode($text);
            
            return $text;
        }
        
        debugLog('Could not extract text from API response', $apiResponse);
        return null;
    }
    
    /**
     * Return success response
     */
    private function success($data = []) {
        http_response_code(200);
        return json_encode(array_merge(['success' => true], $data));
    }
    
    /**
     * Return error response
     */
    private function error($message, $statusCode = 500) {
        http_response_code($statusCode);
        return json_encode([
            'success' => false,
            'message' => $message
        ]);
    }
}

// ============================================
// EXECUTE API
// ============================================

$rephraser = new ContentRephraser();
echo $rephraser->process();
exit;
?>
