<?php
/**
 * ============================================
 * AI CONTENT REPHRASER - CONFIGURATION FILE
 * ============================================
 * 
 * This file contains sensitive configuration
 * including API keys. Keep it secure!
 * 
 * ⚠️ IMPORTANT: Add this file to .gitignore
 *    Don't commit this file to version control!
 */

// ============================================
// GEMINI API CONFIGURATION
// ============================================

// Get your free API key from: https://ai.google.dev/
define('GEMINI_API_KEY', 'AIzaSyANxUXARQiY7yURldO1VHUTiicy-1PfZSs');

// Gemini API endpoint - Using gemini-1.5-flash (most reliable)
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent');

// ============================================
// APPLICATION SETTINGS
// ============================================

// Maximum timeout for API requests (seconds)
define('API_TIMEOUT', 30);

// Cache duration for responses (seconds) - Set to 0 to disable caching
define('CACHE_DURATION', 3600);  // 1 hour

// Enable/disable cache
define('USE_CACHE', true);

// ============================================
// APP CONFIGURATION
// ============================================

/**
 * Maximum text length allowed (in characters)
 * Security measure to prevent abuse
 */
define('MAX_TEXT_LENGTH', 2000);

/**
 * API Rate Limit
 * Maximum requests per IP per minute
 */
define('RATE_LIMIT_REQUESTS', 10);
define('RATE_LIMIT_WINDOW', 60); // seconds

/**
 * API Timeout
 * Maximum time to wait for Gemini API response (in seconds)
 */


/**
 * Enable Debug Mode
 * Set to true for development, false for production
 */
define('DEBUG_MODE', true);

// ============================================
// SECURITY CONFIGURATION
// ============================================

/**
 * Allowed Origins
 * For production, set specific domains
 * Leave empty to allow all origins
 */
define('ALLOWED_ORIGINS', [
    'http://localhost',
    'http://localhost:80',
    'http://localhost:8080',
    'http://127.0.0.1',
]);

/**
 * CORS Headers
 * Cross-Origin Resource Sharing configuration
 */
define('ENABLE_CORS', true);

// ============================================
// DATABASE CONFIGURATION (Optional)
// ============================================

/**
 * If you want to log requests or store history,
 * configure your database here
 */
define('DB_ENABLED', false);
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'content_rephraser');

// ============================================
// EMAIL CONFIGURATION (Optional)
// ============================================

/**
 * For sending error notifications
 */
define('ADMIN_EMAIL', 'admin@example.com');
define('SEND_ERROR_EMAILS', false);

// ============================================
// TONE DEFINITIONS
// ============================================

/**
 * Tone descriptions for AI prompting
 */
$TONE_DEFINITIONS = [
    'formal' => [
        'name' => 'Formal',
        'icon' => '📋',
        'description' => 'Professional, structured, and courteous tone suitable for business communications',
        'keywords' => 'professional, articulate, structured, courteous, formal'
    ],
    'casual' => [
        'name' => 'Casual',
        'icon' => '😊',
        'description' => 'Friendly, conversational, and relaxed tone for everyday communication',
        'keywords' => 'friendly, conversational, relaxed, informal, approachable'
    ],
    'professional' => [
        'name' => 'Professional',
        'icon' => '💼',
        'description' => 'Expert-level language with industry-specific terminology and insights',
        'keywords' => 'expert, professional, technical, authoritative, insightful'
    ],
    'academic' => [
        'name' => 'Academic',
        'icon' => '🎓',
        'description' => 'Scholarly language with proper citations and analytical depth',
        'keywords' => 'scholarly, analytical, formal, research-based, educational'
    ]
];

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Get configuration value safely
 */
function getConfig($key, $default = null) {
    global $TONE_DEFINITIONS;
    
    $config = [
        'tone_definitions' => $TONE_DEFINITIONS,
        'max_text_length' => MAX_TEXT_LENGTH,
        'api_timeout' => API_TIMEOUT,
    ];
    
    return $config[$key] ?? $default;
}

/**
 * Check if API key is configured
 */
function isApiConfigured() {
    return GEMINI_API_KEY !== 'YOUR_GEMINI_API_KEY_HERE' && !empty(GEMINI_API_KEY);
}

/**
 * Get tone prompt instruction
 */
function getTonePrompt($tone) {
    $definitions = getConfig('tone_definitions');
    
    if (isset($definitions[$tone])) {
        return "Rewrite in a {$definitions[$tone]['name']} tone: " . 
               $definitions[$tone]['description'];
    }
    
    return "Rewrite the following text naturally and clearly:";
}

// ============================================
// DEBUG HELPER
// ============================================

/**
 * Log debug information
 */
function debugLog($message, $data = null) {
    if (DEBUG_MODE) {
        $timestamp = date('Y-m-d H:i:s');
        $log = "[{$timestamp}] {$message}";
        
        if ($data !== null) {
            $log .= " | " . json_encode($data);
        }
        
        file_put_contents('debug.log', $log . PHP_EOL, FILE_APPEND);
        error_log($log);
    }
}

// ============================================
// HEADER CONFIGURATION
// ============================================

/**
 * Set security headers
 */
function setSecurityHeaders() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: no-referrer');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

/**
 * Initialize CORS headers
 */
function initializeCORS() {
    if (ENABLE_CORS) {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, ALLOWED_ORIGINS) || empty(ALLOWED_ORIGINS)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization');
            header('Access-Control-Max-Age: 3600');
        }
    }
}

// ============================================
// INITIALIZATION
// ============================================

// Set security headers
setSecurityHeaders();

// Initialize CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    initializeCORS();
    http_response_code(200);
    exit;
}

// Log startup
debugLog('Configuration loaded successfully');
?>
