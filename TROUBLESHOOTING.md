# 🔧 Troubleshooting Guide

Quick solutions for common issues.

---

## Issue #1: "API key not configured"

### ❌ Problem
You see this error when trying to rephrase:
```json
{
  "success": false,
  "message": "API key not configured..."
}
```

### ✅ Solution

**Step 1:** Open `config.php`
```
c:\xaaaamp\htdocs\advance_web\content_rephraser\config.php
```

**Step 2:** Find this line (around line 15):
```php
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
```

**Step 3:** Replace with your actual API key:
```php
define('GEMINI_API_KEY', 'AIzaSyDxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
```

**Step 4:** Save the file

**Step 5:** Refresh your browser (F5)

---

## Issue #2: "Failed to connect to API"

### ❌ Problem
You see this error:
```json
{
  "success": false,
  "message": "Failed to connect to API: [error details]"
}
```

### ✅ Solutions

#### Possible Cause 1: cURL Not Enabled

**Check if cURL is enabled:**
1. Create file `check.php` in htdocs:
```php
<?php
echo extension_loaded('curl') ? 'cURL is enabled ✓' : 'cURL is disabled ✗';
?>
```

2. Go to: `http://localhost/check.php`

**If disabled, enable it:**
1. Locate your `php.ini` file:
   - In XAMPP: `C:\xaaaamp\php\php.ini`

2. Find this line (use Ctrl+F):
   ```
   ;extension=curl
   ```

3. Remove the semicolon:
   ```
   extension=curl
   ```

4. Save and restart Apache in XAMPP

#### Possible Cause 2: Internet Connection

- [ ] Check your internet connection
- [ ] Try opening Google in browser
- [ ] Check if firewall is blocking XAMPP

#### Possible Cause 3: Invalid API Key

- [ ] Check your API key is correct
- [ ] Regenerate key from https://ai.google.dev/
- [ ] No extra spaces in the key

#### Possible Cause 4: Gemini API Down

- [ ] Check API status: https://status.cloud.google.com/
- [ ] Try again in a few minutes

---

## Issue #3: "Rate limit exceeded"

### ❌ Problem
You see this error:
```json
{
  "success": false,
  "message": "Rate limit exceeded. Maximum 10 requests per minute allowed."
}
```

### ✅ Solutions

**Option 1: Wait**
- Just wait 1 minute
- Requests counter resets automatically

**Option 2: Increase Limit** (Not recommended for beginners)

Open `config.php` and change:
```php
define('RATE_LIMIT_REQUESTS', 10); // Change to 20
```

---

## Issue #4: Dark Mode Not Working

### ❌ Problem
Dark mode toggle doesn't work or doesn't persist.

### ✅ Solution

**Step 1:** Clear browser cache
```
Ctrl + Shift + Delete
```

**Step 2:** Check if localStorage is enabled
- In Chrome: Settings → Privacy → Cookies
- Make sure "Cookies and site data" is allowed

**Step 3:** Reload page
```
F5 or Ctrl + R
```

**Step 4:** Click moon icon again

**Step 5:** If still not working:
- Check browser console (F12)
- Look for JavaScript errors
- Try a different browser

---

## Issue #5: Copy to Clipboard Not Working

### ❌ Problem
Copy button doesn't copy text to clipboard.

### ✅ Solution

**Note:** Copy only works on:
- ✅127.0.0.1 (localhost)
- ✅ HTTPS (encrypted connection)

**If on localhost and it doesn't work:**

1. **Check browser console** (F12)
   - Look for any JavaScript errors
   - Red error messages?

2. **Check browser settings**
   - Chrome: Settings → Privacy → Site Settings
   - Make sure clipboard access is allowed

3. **Try different browser**
   - Try Firefox, Edge, or Safari
   - See if issue persists

4. **Check code**
   - Verify script.js is loaded
   - Check application tab in DevTools

---

## Issue #6: Text Not Updating Character Count

### ❌ Problem
Word and character count don't update as you type.

### ✅ Solution

1. **Reload page**
   ```
   F5
   ```

2. **Check browser console** (F12)
   - Do you see JavaScript errors?
   - Red text in Console tab?

3. **Clear cache**
   ```
   Ctrl + Shift + Delete
   Select "All time"
   Clear cached images/files
   Refresh page (F5)
   ```

4. **Check file permissions**
   - Verify script.js exists in folder
   - Check file is not corrupted
   - Re-download if needed

---

## Issue #7: Page Not Loading

### ❌ Problem
You go to `http://localhost/advance_web/content_rephraser/` and get blank page or error.

### ✅ Solution

**Step 1: Check Apache is running**
- Open XAMPP Control Panel
- Click START for Apache
- Wait until it shows "Running" in green

**Step 2: Check file exists**
```
c:\xaaaamp\htdocs\advance_web\content_rephraser\index.php
```
- Should exist and have content
- Size should be > 10 KB

**Step 3: Check file permissions**
- Right-click index.php
- Properties → Security
- Ensure your user has Read & Execute

**Step 4: Try different URL**
```
http://127.0.0.1/advance_web/content_rephraser/
http://localhost:80/advance_web/content_rephraser/
```

**Step 5: Check error logs**
- XAMPP Control Panel
- Click "Logs" button
- Check Apache error.log

---

## Issue #8: All Styling Broken (Page Looks Ugly)

### ❌ Problem
Page loads but looks terrible - no styling, buttons look wrong.

### ✅ Solution

**Step 1: Check CSS file is loaded**
- Open browser DevTools (F12)
- Go to Network tab
- Refresh page
- Look for style.css
- Should show status 200

**If status is 404:**
- style.css is missing or in wrong location
- Check file:
  ```
  c:\xaaaamp\htdocs\advance_web\content_rephraser\style.css
  ```

**Step 2: Clear browser cache**
```
Ctrl + Shift + Delete
```

**Step 3: Force refresh**
```
Ctrl + F5
```

---

## Issue #9: Bootstrap Not Working (No Responsive Design)

### ❌ Problem
Page doesn't look responsive on mobile.

### ✅ Solution

1. **Check meta viewport tag**
   - Open index.php
   - Should have:
     ```html
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     ```

2. **Check Bootstrap CDN**
   - Internet connection working?
   - Firewall blocking CDN?
   - Try offline CSS if repeated issue

3. **Test on mobile**
   - Actual phone/tablet
   - Or Chrome DevTools (F12 → Toggle device toolbar)

---

## Issue #10: JavaScript Console Has Errors

### ❌ Problem
When you open browser console (F12), you see red error messages.

### ✅ Solutions by Error Type

**"Uncaught ReferenceError: X is not defined"**
- Check script.js is loaded
- Verify HTML has `<script src="script.js"></script>`

**"CORS error"**
- Check ALLOWED_ORIGINS in config.php
- Add your URL to the list

**"script.js:123 Failed to fetch"**
- Check api.php exists and is accessible
- Check PHP file has no syntax errors

**"Unexpected token < in JSON at position 0"**
- api.php is returning HTML instead of JSON
- Check for PHP syntax errors
- Enable DEBUG_MODE to see what's happening

---

## Issue #11: Text Length Limit Not Working

### ❌ Problem
I can paste more than 2000 characters.

### ✅ Solution

The limit is enforced on the server (for security). To test:

1. Paste 2001+ characters
2. Click "Rephrase Content"
3. You should get error message

**To change limit:**
Open `config.php`:
```php
define('MAX_TEXT_LENGTH', 2000); // Change to desired number
```

---

## Issue #12: Keyboard Shortcuts Not Working

### ❌ Problem
Ctrl+Enter and other shortcuts don't work.

### ✅ Solution

1. **Ctrl+Enter shortcut:**
   - Click in the **input textarea**
   - Hold Ctrl and press Enter
   - Should start rephrasing

2. **Ctrl+Shift+C shortcut:**
   - First generate output (rephraise something)
   - Click in the output textarea
   - Hold Ctrl+Shift and press C
   - Or just click the Copy button

3. **Not working?**
   - Check browser console for errors
   - Try clicking Copy button instead
   - Try in different browser

---

## Issue #13: API Response is Null or Empty

### ❌ Problem
Gemini API returns empty response.

### ✅ Solution

1. **Enable debug mode** in config.php:
   ```php
   define('DEBUG_MODE', true);
   ```

2. **Check debug.log** for details:
   ```
   c:\xaaaamp\htdocs\advance_web\content_rephraser\debug.log
   ```

3. **Common causes:**
   - Invalid API key
   - API quota exceeded
   - Text too long (>2000 chars)
   - Network timeout

4. **Solutions:**
   - Verify API key
   - Check Google Cloud Console for quota
   - Try shorter text
   - Increase timeout in config.php

---

## Issue #14: Page Keeps Reloading

### ❌ Problem
Page keeps refreshing/reloading automatically.

### ✅ Solution

1. **Check for redirects**
   - In Network tab, do you see multiple requests?
   - Check for 301 or 302 status codes?

2. **Clear browser data**
   ```
   Ctrl + Shift + Delete
   Clear everything
   Restart browser
   ```

3. **Check config.php**
   - Look for redirect code
   - Should not have any header() redirects

4. **Check server logs**
   - XAMPP → Logs → apache_error.log
   - Look for error messages

---

## Issue #15: AJAX Request Takes Too Long

### ❌ Problem
Takes 30+ seconds to get response, or times out.

### ✅ Solution

1. **Check internet speed**
   - Test on speedtest.net
   - Need at least 1 Mbps

2. **Increase timeout** in config.php:
   ```php
   define('API_TIMEOUT', 30); // Increase to 60
   ```

3. **Check server load**
   - Are you running too many things?
   - Close unnecessary programs
   - Try again during off-peak hours

4. **Try smaller text**
   - Longer text takes longer
   - Try text under 500 characters

---

## General Troubleshooting Steps

### For ANY Issue:

**Step 1: Restart XAMPP**
- Stop Apache
- Stop MySQL
- Wait 5 seconds
- Start Apache
- Start MySQL

**Step 2: Clear Cache**
```
Ctrl + Shift + Delete
Clear all
```

**Step 3: React Browser**
- Close browser completely
- Reopen it
- Go to http://localhost/advance_web/content_rephraser/

**Step 4: Check Console**
- Press F12
- Go to Console tab
- Look for red errors

**Step 5: Check Network**
- Press F12
- Go to Network tab
- Refresh page
- Look for failed requests (red text, 404/500 status)

**Step 6: Enable Debug Mode**
- Open config.php
- Set `define('DEBUG_MODE', true);`
- Check generated debug.log

---

## When All Else Fails

1. **Delete everything and start fresh**
   - Download files again
   - Extract to correct folder
   - Redo setup

2. **Try different browser**
   - Firefox
   - Edge
   - Safari
   - Chrome

3. **Check file integrity**
   - Verify file sizes are OK
   - No corrupted files
   - All 8 files present

4. **Verify PHP version**
   ```php
   <?php echo phpversion(); ?>
   ```
   Should show 7.4 or higher

5. **Check XAMPP Version**
   - XAMPP should be recent version
   - Update if very old

---

## Getting Help

If you're still stuck:

1. **Check documentation**
   - Read SETUP.md
   - Check API_DOCUMENTATION.md
   - Look at code comments

2. **Enable debug mode**
   - Check debug.log for clues
   - Share log details when asking for help

3. **Verify prerequisites**
   - PHP 7.4+
   - cURL enabled
   - Internet connection
   - Gemini API key valid

4. **Test individually**
   - Test API connection with cURL
   - Test database connection
   - Test file permissions

---

## Quick Reference

| Issue | Quick Fix |
|-------|-----------|
| API key error | Check config.php, verify key |
| Connection failed | Enable cURL, check internet |
| Rate limit | Wait 1 minute or increase limit |
| Dark mode broken | Clear cache, F5 refresh |
| No styling | Check style.css loaded, Ctrl+F5 |
| Copy not working | Works only on localhost/HTTPS |
| Slow response | Check internet,increase timeout |
| Page blank | Check Apache running, refresh |
| Errors in console | Check files exist, check syntax |

---

## Prevention Tips

✅ Keep backups of config.php (without API key)
✅ Monitor API usage regularly
✅ Update API key if compromised
✅ Check server logs monthly
✅ Test after any changes
✅ Use version control (Git)
✅ Document your customizations

---

**Last Updated: 2026-02-27**

**Still need help?** Check debug logs and console for specific error messages.

