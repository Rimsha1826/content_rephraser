# 🎯 AI Content Rephraser - Quick Start Guide

## 5-Minute Setup

### Step 1️⃣: Get API Key (30 seconds)
```
1. Go to: https://ai.google.dev/
2. Click "Get API Key"
3. Copy your key
```

### Step 2️⃣: Add API Key (1 minute)
```
1. Open: content_rephraser/config.php
2. Find: define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
3. Replace with your key
4. Save file
```

### Step 3️⃣: Start XAMPP (1 minute)
```
1. Open XAMPP Control Panel
2. Click START for Apache
3. Wait until it shows "Running" ✓
```

### Step 4️⃣: Open Application (1 minute)
```
1. Open browser
2. Go to: http://localhost/advance_web/content_rephraser/
3. Done! 🎉
```

### Step 5️⃣: Test It (2 minutes)
```
1. Paste text in the input box
2. Select a tone (Formal, Casual, etc.)
3. Click "Rephrase Content"
4. Wait for AI magic ✨
5. Click "Copy to Clipboard"
```

---

## 📁 Project Structure

```
content_rephraser/
├── index.php      ← Frontend (open this in browser)
├── script.js      ← JavaScript AJAX
├── style.css      ← Animations & design
├── api.php        ← Backend (Gemini integration)
├── config.php     ← Configuration (set API key here!)
└── SETUP.md       ← Detailed documentation
```

---

## ✨ Features

✅ **Modern UI** - Bootstrap 5 + Glassmorphism design
✅ **4 Tones** - Formal, Casual, Professional, Academic  
✅ **Dark Mode** - Click moon icon to toggle
✅ **Copy Button** - One-click clipboard copy
✅ **Real-time Stats** - Word and character count
✅ **Fast Processing** - Gemini 2.0 Flash (lightning speed)
✅ **Secure** - Input validation + rate limiting
✅ **Responsive** - Works on mobile, tablet, desktop

---

## 🔧 Common Issues & Fixes

| Issue | Fix |
|-------|-----|
| "API key not configured" | Check config.php - make sure API key is set |
| "Failed to connect to API" | Enable cURL in PHP or check internet |
| "Rate limit exceeded" | Wait 1 minute before next request |
| Dark mode not working | Clear browser cache (Ctrl+Shift+Delete) |
| Copy button not working | Works on HTTPS or localhost only |

---

## 📊 Usage Examples

### Example 1: Formal Tone
**Input:**
```
yo what's up bro, that new movie was fire ngl
```

**Output (Formal):**
```
Hello, I hope you are well. That recent film was quite impressive, to be honest.
```

---

### Example 2: Academic Tone
**Input:**
```
water is wet and keeps you hydrated
```

**Output (Academic):**
```
Aqueous substances maintain inherent moisture properties and serve as an essential medium for biological hydration and metabolic homeostasis.
```

---

### Example 3: Professional Tone
**Input:**
```
we need to fix the bugs in our code
```

**Output (Professional):**
```
We should prioritize addressing the identified defects within our codebase to enhance system reliability and performance.
```

---

## 🎨 Customization

### Change Maximum Text Length
Edit `config.php`:
```php
define('MAX_TEXT_LENGTH', 3000); // Now 3000 instead of 2000
```

### Change Rate Limit
```php
define('RATE_LIMIT_REQUESTS', 20); // 20 requests per minute
```

### Change AI Model
```php
define('GEMINI_MODEL', 'gemini-1.5-pro'); // More powerful
```

---

## 🚀 Deploy to Live Server

1. Upload all files to your server
2. Make sure PHP 7.4+ is installed
3. Update `config.php` with production API key
4. Ensure HTTPS is enabled
5. That's it! 

---

## 📚 Full Documentation

Read [SETUP.md](SETUP.md) for:
- Detailed installation instructions
- Security best practices
- API configuration options
- Production deployment guide
- Troubleshooting guide
- Advanced customization

---

## 💡 Pro Tips

1. **Keyboard Shortcuts:**
   - `Ctrl + Enter` - Rephrase (while in input)
   - `Ctrl + Shift + C` - Copy (while output visible)

2. **For Bulk Content:**
   - Split large documents into 2000-char chunks
   - Rephrase each separately
   - Combine results

3. **Best Results:**
   - Use clear, well-structured input
   - Match tone to your use case
   - Always review output for accuracy

4. **Monitor API Usage:**
   - Check your quota at: https://console.cloud.google.com/
   - Gemini has free tier with generous limits
   - Paid plans available for heavy users

---

## 🔐 Security Notes

✅ Your text and API key are kept secure
✅ No data is stored on our servers
✅ Input is validated and sanitized
✅ API key is stored locally in config.php
✅ Never commit config.php to GitHub

---

## ❓ FAQ

**Q: Is it free to use?**
A: Yes! Gemini offers free API access up to 15 requests/minute (more than enough for most users).

**Q: What languages does it support?**
A: Any language that Gemini supports (100+ languages).

**Q: Can I run it offline?**
A: No, it requires internet to call Gemini API. But the code is fully open source - you can modify it!

**Q: Is my data stored?**
A: No, nothing is stored. Each request is processed and forgotten.

**Q: Can I host it on shared hosting?**
A: Yes, as long as PHP 7.4+ and cURL are available.

---

## 📞 Need Help?

- Check `SETUP.md` for detailed guide
- Check `debug.log` if DEBUG_MODE is true
- Visit: https://ai.google.dev/docs for API docs
- Check browser console (F12) for JavaScript errors

---

## 🎯 What's Possible

With AI Content Rephraser, you can:

✨ Improve blog post quality
✨ Rephrase social media content  
✨ Rewrite emails professionally
✨ Make academic papers sound better
✨ Polish product descriptions
✨ Improve SEO content
✨ Adjust tone for different audiences
✨ Quick content variations

---

## 📈 Use Cases

**Content Creators:**
- Rephrase blog posts for better engagement
- Create variations for different platforms

**Freelance Writers:**
- Quick edits for multiple clients
- Improve writing clarity

**Students:**
- Paraphrase sources properly
- Practice academic writing

**SEO Professionals:**
- Create unique content variations
- Improve keyword integration

**Marketing Teams:**
- Adjust messaging for different tones
- A/B test different phrasings

---

**🚀 Ready to go? Open `index.php` now!**

---

Version 1.0 | Built with ❤️ | 2026
