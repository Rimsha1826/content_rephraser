# 🚀 AI Content Rephraser - Complete Setup Guide

## 📋 Table of Contents
1. [Prerequisites](#prerequisites)
2. [Installation Steps](#installation-steps)
3. [API Configuration](#api-configuration)
4. [Testing](#testing)
5. [Security Best Practices](#security-best-practices)
6. [Troubleshooting](#troubleshooting)
7. [Features Overview](#features-overview)

---

## Prerequisites

Before you begin, make sure you have:

✅ **XAMPP** (or any PHP server) installed and running
✅ **PHP 7.4+** (check with `php -v`)
✅ **cURL extension enabled** in PHP
✅ **Gemini API Key** (free from Google AI Studio)

### Check XAMPP Installation

```bash
# Windows: Open Command Prompt
php -v

# Should show: PHP 7.4.x or higher
```

### Verify cURL is Enabled

1. Create a test file `test.php` in htdocs:
```php
<?php
echo extension_loaded('curl') ? 'cURL enabled ✓' : 'cURL NOT enabled ✗';
?>
```

2. Visit: `http://localhost/test.php`

---

## Installation Steps

### Step 1: Start XAMPP

1. Open **XAMPP Control Panel**
2. Click **Start** for Apache and MySQL
3. Verify Apache is running (should show "Running" in green)

### Step 2: Navigate to Project Directory

The files should be placed in:
```
C:\xaaaamp\htdocs\advance_web\content_rephraser\
```

Files you should have:
- ✓ `index.php` - Frontend with Bootstrap UI
- ✓ `script.js` - JavaScript with AJAX
- ✓ `style.css` - Modern CSS with animations
- ✓ `api.php` - Backend API handler
- ✓ `config.php` - Configuration file

### Step 3: Create `.gitignore` (Optional but Recommended)

Create a file named `.gitignore` in the project root:

```
config.php
debug.log
.DS_Store
*.log
node_modules/
.env
```

This prevents your API key from being committed to version control.

### Step 4: Get Your Gemini API Key

1. Go to: **https://ai.google.dev/**
2. Click **"Get API Key"**
3. Select or create a Google Cloud project
4. Enable the **Generative AI API**
5. Copy your API key
6. Keep it secure!

### Step 5: Configure API Key

1. Open `config.php` in your editor
2. Find this line:
```php
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
```
3. Replace with your actual key:
```php
define('GEMINI_API_KEY', 'sk-1234567890abcdef...');
```
4. **Save the file**

### Step 6: Access the Application

1. Open your browser
2. Navigate to:
```
http://localhost/advance_web/content_rephraser/
```
3. You should see the beautiful Content Rephraser interface!

---

## API Configuration

### Gemini Models Available

```php
// Fastest (Recommended - saves API quota)
'gemini-2.0-flash'

// More powerful but slower
'gemini-1.5-pro'

// Good balance
'gemini-1.5-flash'
```

To change the model, edit `config.php`:

```php
define('GEMINI_MODEL', 'gemini-2.0-flash'); // Change this
```

### Adjust Settings in config.php

#### Maximum Text Length
```php
define('MAX_TEXT_LENGTH', 2000); // Change to desired limit
```

#### Rate Limiting
```php
define('RATE_LIMIT_REQUESTS', 10); // Max 10 requests per minute
define('RATE_LIMIT_WINDOW', 60); // Per 60 seconds
```

#### API Timeout
```php
define('API_TIMEOUT', 30); // Seconds to wait for response
```

#### Debug Mode (Development Only)
```php
define('DEBUG_MODE', true); // Set to false in production
```

---

## Testing

### Test 1: Basic Functionality

1. Go to the application
2. Paste this text:
```
The quick brown fox jumps over the lazy dog.
```
3. Select tone: **Formal**
4. Click **Rephrase Content**
5. You should see rephrased text within 5-10 seconds

### Test 2: Different Tones

Try these tones with the same text:
- 📋 **Formal** - Professional business language
- 😊 **Casual** - Friendly, conversational
- 💼 **Professional** - Expert-level terminology
- 🎓 **Academic** - Scholarly and educational

### Test 3: Error Handling

Try these scenarios to test error handling:

**Too long text:**
```
[Paste more than 2000 characters]
Result: Should show error "Maximum 2000 characters"
```

**Too short text:**
```
Hello
Result: Should show error "Text must be at least 10 characters"
```

**Empty input:**
```
[Leave empty and click Rephrase]
Result: Should show notification "Please enter some text"
```

### Test 4: Dark Mode

Click the moon icon in the top-right corner to toggle dark/light mode.

### Test 5: Copy to Clipboard

1. Generate rephrased text
2. Click **Copy to Clipboard** button
3. Paste in a text editor
4. The text should be copied correctly

---

## Security Best Practices

### 1. Protect Your API Key

❌ **DON'T:**
```php
// Never commit this to GitHub
define('GEMINI_API_KEY', 'sk-xxx');
```

✅ **DO:**
```php
// Use .gitignore to prevent commits
// Or use environment variables
$apiKey = getenv('GEMINI_API_KEY');
```

### 2. Input Validation

The app automatically:
- ✓ Sanitizes all user input
- ✓ Limits text to 2000 characters
- ✓ Prevents XSS attacks with htmlspecialchars()
- ✓ Implements rate limiting

### 3. HTTPS in Production

For production deployment:

```php
// Add to api.php
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    http_response_code(403);
    die('HTTPS required');
}
```

### 4. CORS Configuration

For cross-origin requests, whitelist domains:

```php
define('ALLOWED_ORIGINS', [
    'https://yourdomain.com',
    'https://www.yourdomain.com',
]);
```

### 5. Monitor API Usage

Check your Gemini API quota:
1. Go to: https://console.cloud.google.com/
2. Navigate to **Generative AI API**
3. Check usage statistics

### 6. Rate Limiting

The app limits requests to prevent abuse:
```php
define('RATE_LIMIT_REQUESTS', 10); // Per minute per IP
```

---

## Troubleshooting

### ❌ "API key not configured"

**Solution:**
1. Open `config.php`
2. Check if `GEMINI_API_KEY` is filled correctly
3. Make sure there are no extra spaces
4. Verify the key from https://ai.google.dev/

### ❌ "Failed to connect to API"

**Possible causes:**
1. **cURL not enabled** - Check with `php -i | grep curl`
2. **Internet connection issue** - Check your internet
3. **Firewall blocking** - Allow XAMPP through firewall
4. **API quota exceeded** - Check Google Cloud Console

**Solution:**
```bash
# Enable cURL in php.ini
# Find this line and uncomment:
; extension=curl
# Change to:
extension=curl
# Restart Apache
```

### ❌ "Rate limit exceeded"

**Solution:**
Wait 1 minute before making another request, or:
1. Increase the limit in `config.php`:
```php
define('RATE_LIMIT_REQUESTS', 20); // Increased from 10
```

### ❌ Dark mode not working

**Solution:**
1. Check browser console (F12) for errors
2. Clear browser cache (Ctrl+Shift+Delete)
3. Verify `script.js` is loaded correctly

### ❌ Copy to clipboard not working

**Solution:**
1. Only works over HTTPS or localhost
2. Check browser console for errors
3. Verify browser permissions:
   - Chrome/Edge: Settings → Privacy → Clipboard

### ❌ Text not updating character count

**Solution:**
1. Reload the page
2. Check browser console for JavaScript errors
3. Verify `script.js` is properly linked

---

## Features Overview

### 🎨 User Interface
- **Bootstrap 5** responsive design
- **Glassmorphism** card effects
- **Gradient backgrounds** for modern look
- **Smooth animations** on all interactions
- **Dark/Light mode toggle**

### ✍️ Input Section
- Large textarea for content input
- **4 tone options**: Formal, Casual, Professional, Academic
- Real-time **word and character count**
- Input limit enforcement (2000 characters)
- Clear button to reset

### 🤖 AI Features
- **Gemini API** integration
- Maintains original meaning while improving clarity
- Separate tone handling for each style
- **Fast processing** (2-10 seconds typically)
- Structured JSON responses

### ⚡ Interactive Elements
- **AJAX requests** (no page reload)
- **Loading spinner** during processing
- **Success/Error notifications** with Toast
- **Copy to clipboard** button
- Real-time statistics

### 🔐 Security
- Input sanitization against XSS
- Rate limiting (10 requests/minute default)
- Character limit enforcement
- API key in secure config file
- CORS configuration
- Security headers

### 📱 Responsive Design
- Works on desktop, tablet, mobile
- Optimized touch controls
- Mobile-friendly fonts and buttons
- Adaptive layouts

---

## Advanced Configuration

### Custom Tone Definitions

Edit `config.php`:

```php
$TONE_DEFINITIONS = [
    'formal' => [
        'name' => 'Formal',
        'description' => 'Your description here',
        'keywords' => 'professional, articulate'
    ],
    // Add more tones...
];
```

### Enable Database Logging (Optional)

```php
define('DB_ENABLED', true);
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'password');
define('DB_NAME', 'content_rephraser');
```

### Send Error Emails (Optional)

```php
define('ADMIN_EMAIL', 'you@example.com');
define('SEND_ERROR_EMAILS', true);
```

---

## Production Deployment

### Pre-deployment Checklist

- [ ] ✓ Update `GEMINI_API_KEY` with production key
- [ ] ✓ Set `DEBUG_MODE` to `false`
- [ ] ✓ Enable HTTPS
- [ ] ✓ Update `ALLOWED_ORIGINS` with your domain
- [ ] ✓ Test all functionality on live server
- [ ] ✓ Monitor API usage in Console
- [ ] ✓ Set strong rate limits
- [ ] ✓ Regular backups of `config.php` (without key)

### Recommended Server Requirements

```
PHP Version: 7.4 or higher
Extensions: cURL (required)
Memory: 128MB minimum
Max upload: 2MB
Execution time: 45 seconds
```

---

## File Structure

```
content_rephraser/
├── index.php          # Main frontend
├── script.js          # JavaScript (AJAX, DOM)
├── style.css          # CSS styling
├── api.php            # Backend API handler
├── config.php         # Configuration & secrets
├── SETUP.md           # This file
└── debug.log          # Debug logs (auto-generated)
```

---

## Quick Reference

| Feature | Status |
|---------|--------|
| Bootstrap 5 UI | ✅ Complete |
| Glassmorphism Design | ✅ Complete |
| Dark/Light Mode | ✅ Complete |
| AJAX Integration | ✅ Complete |
| Gemini API | ✅ Complete |
| Input Validation | ✅ Complete |
| Rate Limiting | ✅ Complete |
| Copy to Clipboard | ✅ Complete |
| Word/Char Count | ✅ Complete |
| Error Handling | ✅ Complete |
| Security Headers | ✅ Complete |
| Responsive Design | ✅ Complete |

---

## Support Resources

- **Gemini API Docs**: https://ai.google.dev/docs
- **Bootstrap Documentation**: https://getbootstrap.com/docs
- **PHP Documentation**: https://www.php.net/docs.php
- **XAMPP Guide**: https://www.apachefriends.org/

---

## API Request Example

### Using cURL

```bash
curl -X POST http://localhost/advance_web/content_rephraser/api.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "rephrase",
    "text": "The quick brown fox jumps over the lazy dog.",
    "tone": "formal"
  }'
```

### Using JavaScript Fetch

```javascript
fetch('api.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        action: 'rephrase',
        text: 'Your text here',
        tone: 'formal'
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Using Python Requests

```python
import requests

response = requests.post('http://localhost/advance_web/content_rephraser/api.php', 
    json={
        'action': 'rephrase',
        'text': 'Your text here',
        'tone': 'formal'
    }
)
print(response.json())
```

---

## Version History

- **v1.0** (2026-02-27) - Initial release
  - All features implemented
  - Production-ready code
  - Comprehensive documentation

---

## License

This project is open source. Use freely for educational and commercial purposes.

---

## Credits

Built with:
- **Bootstrap 5** - UI Framework
- **Gemini API** - AI Engine
- **Font Awesome** - Icons
- **Google Fonts** - Typography

---

**Happy rephrasing! 🚀**

For issues or suggestions, check the debug.log file (if DEBUG_MODE is true).

