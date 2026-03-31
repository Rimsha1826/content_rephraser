<!-- 🌐 -->
# API Documentation - AI Content Rephraser

## Overview

This document provides complete technical documentation for the AI Content Rephraser API.

---

## Table of Contents

1. [API Endpoints](#api-endpoints)
2. [Request Format](#request-format)
3. [Response Format](#response-format)
4. [Authentication](#authentication)
5. [Rate Limiting](#rate-limiting)
6. [Error Handling](#error-handling)
7. [Examples](#examples)
8. [Security](#security)

---

## API Endpoints

### Base URL
```
http://localhost/advance_web/content_rephraser/api.php
```

### Rephrase Endpoint
```
POST /api.php
```

---

## Request Format

### HTTP Method
```
POST
```

### Headers
```
Content-Type: application/json
```

### Request Body

```json
{
  "action": "rephrase",
  "text": "Your text to rephrase here",
  "tone": "formal"
}
```

### Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `action` | string | Yes | Must be "rephrase" |
| `text` | string | Yes | Text to rephrase (10-2000 characters) |
| `tone` | string | Yes | One of: formal, casual, professional, academic |

### Valid Tones

```
📋 formal       - Professional, structured language
😊 casual       - Friendly, conversational tone
💼 professional - Expert-level terminology
🎓 academic     - Scholarly, analytical language
```

---

## Response Format

### Success Response (HTTP 200)

```json
{
  "success": true,
  "rephrased_text": "Your rephrased content here...",
  "original_length": 45,
  "rephrased_length": 52
}
```

### Error Response (HTTP 4xx or 5xx)

```json
{
  "success": false,
  "message": "Error description here"
}
```

---

## Response Codes

| Code | Meaning | Example |
|------|---------|---------|
| 200 | Success | Content rephrased successfully |
| 400 | Bad Request | Invalid tone, empty text, text too long |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Server Error | API key misconfiguration, Gemini API error |

---

## Authentication

API key is stored in `config.php`:

```php
define('GEMINI_API_KEY', 'your-key-here');
```

Get your free key from: https://ai.google.dev/

### API Key Security

⚠️ **IMPORTANT:**
- Never expose your API key in frontend code
- Never commit config.php to version control
- Use environment variables in production
- Rotate keys regularly

---

## Rate Limiting

### Default Limits

```
10 requests per minute per IP address
```

### Configuration

Edit `config.php`:

```php
define('RATE_LIMIT_REQUESTS', 10);  // Max requests
define('RATE_LIMIT_WINDOW', 60);    // Per 60 seconds
```

### Rate Limit Headers

The response includes headers:

```
X-RateLimit-Limit: 10
X-RateLimit-Remaining: 9
X-RateLimit-Reset: 1234567890
```

### When Limit Exceeded

```json
{
  "success": false,
  "message": "Rate limit exceeded. Maximum 10 requests per minute allowed."
}
```

HTTP Status: `429 Too Many Requests`

---

## Error Handling

### Validation Errors

#### Missing Action
```json
{
  "success": false,
  "message": "Action is required."
}
```

#### Missing Text
```json
{
  "success": false,
  "message": "Text is required."
}
```

#### Text Too Short
```json
{
  "success": false,
  "message": "Text must be at least 10 characters long."
}
```

#### Text Too Long
```json
{
  "success": false,
  "message": "Text exceeds maximum length of 2000 characters."
}
```

#### Invalid Tone
```json
{
  "success": false,
  "message": "Invalid tone selected."
}
```

### API Errors

#### API Key Not Configured
```json
{
  "success": false,
  "message": "API key not configured. Please add your Gemini API key to config.php"
}
```

#### Connection Error
```json
{
  "success": false,
  "message": "Failed to connect to API: [error details]"
}
```

#### Invalid Response
```json
{
  "success": false,
  "message": "Failed to generate rephrased content."
}
```

---

## Examples

### Example 1: Using cURL

```bash
curl -X POST http://localhost/advance_web/content_rephraser/api.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "rephrase",
    "text": "The quick brown fox jumps over the lazy dog.",
    "tone": "formal"
  }'
```

**Response:**
```json
{
  "success": true,
  "rephrased_text": "The swift auburn canine leaps over the indolent feline.",
  "original_length": 44,
  "rephrased_length": 47
}
```

---

### Example 2: Using JavaScript Fetch API

```javascript
const text = "I really like this product and recommend it!";
const tone = "professional";

fetch('api.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    action: 'rephrase',
    text: text,
    tone: tone
  })
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Rephrased:', data.rephrased_text);
    console.log('Stats:', {
      original: data.original_length,
      rephrased: data.rephrased_length
    });
  } else {
    console.error('Error:', data.message);
  }
})
.catch(error => console.error('Network error:', error));
```

---

### Example 3: Using Python

```python
import requests
import json

url = 'http://localhost/advance_web/content_rephraser/api.php'

payload = {
    'action': 'rephrase',
    'text': 'This is a test sentence that needs rephrasing.',
    'tone': 'academic'
}

headers = {
    'Content-Type': 'application/json'
}

response = requests.post(url, json=payload, headers=headers)

if response.status_code == 200:
    data = response.json()
    if data['success']:
        print(f"Original: {payload['text']}")
        print(f"Rephrased: {data['rephrased_text']}")
        print(f"Original length: {data['original_length']}")
        print(f"Rephrased length: {data['rephrased_length']}")
    else:
        print(f"Error: {data['message']}")
else:
    print(f"HTTP Error: {response.status_code}")
```

---

### Example 4: Using Node.js/Express

```javascript
const axios = require('axios');

async function rephraseContent(text, tone) {
  try {
    const response = await axios.post(
      'http://localhost/advance_web/content_rephraser/api.php',
      {
        action: 'rephrase',
        text: text,
        tone: tone
      },
      {
        headers: {
          'Content-Type': 'application/json'
        }
      }
    );

    if (response.data.success) {
      console.log('Rephrased:', response.data.rephrased_text);
      return response.data;
    } else {
      console.error('Error:', response.data.message);
      throw new Error(response.data.message);
    }
  } catch (error) {
    console.error('Request failed:', error.message);
    throw error;
  }
}

// Usage
rephraseContent('Hello world!', 'formal')
  .then(data => console.log(data))
  .catch(error => console.error(error));
```

---

### Example 5: Using PHP

```php
<?php

$api_url = 'http://localhost/advance_web/content_rephraser/api.php';

$data = [
    'action' => 'rephrase',
    'text' => 'This is a sample text for rephrasing.',
    'tone' => 'casual'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
        'timeout' => 30
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($api_url, false, $context);

if ($result !== false) {
    $response = json_decode($result, true);
    
    if ($response['success']) {
        echo "Rephrased: " . $response['rephrased_text'];
    } else {
        echo "Error: " . $response['message'];
    }
} else {
    echo "Failed to connect to API";
}

?>
```

---

## Security

### Input Validation

All inputs are validated:

```
✓ Text length checked (10-2000 characters)
✓ Special characters sanitized
✓ HTML entities escaped
✓ XSS protection enabled
✓ Tone validation against whitelist
```

### Output Safety

Response is always JSON-encoded:

```json
{
  "success": true,
  "rephrased_text": "Properly escaped HTML &lt; entities"
}
```

### API Key Protection

```php
// ✓ Key stored in config.php (not in code)
// ✓ Config.php ignored in .gitignore
// ✓ No key in logs or responses
// ✓ HTTPS enforced in production
```

### CORS Security

Default CORS configuration in `config.php`:

```php
define('ALLOWED_ORIGINS', [
    'http://localhost',
    'http://localhost:80',
    'http://localhost:8080',
    'http://127.0.0.1',
]);
```

### Rate Limiting

Protects against abuse:

```
✓ IP-based tracking
✓ Configurable limits
✓ Session-based counting
✓ Automatic reset per minute
```

---

## Advanced Configuration

### Adjust API Timeout

```php
define('API_TIMEOUT', 30); // seconds
```

### Custom Tone Definitions

```php
$TONE_DEFINITIONS = [
    'formal' => [
        'name' => 'Formal',
        'description' => 'Professional language',
        'keywords' => 'professional, formal'
    ],
    // Add custom tones...
];
```

### Debug Mode

Enable for development:

```php
define('DEBUG_MODE', true);
// Logs to: debug.log
```

---

## Performance Metrics

### Average Response Time

| Scenario | Time |
|----------|------|
| Simple text (50 chars) | 2-3 sec |
| Medium text (500 chars) | 4-6 sec |
| Large text (2000 chars) | 7-10 sec |

### API Quota

Gemini free tier:
- **15 requests per minute**
- **1 million requests per day**
- **More than enough** for typical usage

---

## Monitoring & Logging

### Enable Logging

```php
define('DEBUG_MODE', true);
```

### Check Logs

```bash
tail -f debug.log
```

### Log Format

```
[2026-02-27 10:30:45] Starting rephrase | {"tone": "formal", "length": 150}
[2026-02-27 10:30:48] Rephrase completed successfully
```

---

## Webhook Integration (Future)

Planned feature for async processing:

```javascript
{
  "action": "rephrase",
  "text": "Your text...",
  "tone": "formal",
  "webhook": "https://yoursite.com/webhook"
}
```

---

## Support & Troubleshooting

### Common Issues

1. **"API key not configured"**
   - Check config.php
   - Ensure key is not 'YOUR_GEMINI_API_KEY_HERE'

2. **"Rate limit exceeded"**
   - Wait 1 minute
   - Or increase RATE_LIMIT_REQUESTS

3. **"Failed to connect to API"**
   - Check internet connection
   - Enable cURL extension
   - Verify API URL

4. **"Invalid JSON"**
   - Check request format
   - Use proper quotes
   - Validate JSON syntax

---

## Related Documentation

- [README.md](README.md) - Quick start guide
- [SETUP.md](SETUP.md) - Detailed installation
- [config.php](config.php) - Configuration options
- [api.php](api.php) - API source code

---

## Version Information

- **Version**: 1.0
- **Release Date**: 2026-02-27
- **API Version**: v1
- **Gemini Model**: gemini-2.0-flash

---

## License & Attribution

Open source project using Google's Gemini API

**Built with:**
- Gemini API
- Bootstrap 5
- PHP 7.4+

---

**Last Updated**: 2026-02-27
**Status**: Production Ready ✅
