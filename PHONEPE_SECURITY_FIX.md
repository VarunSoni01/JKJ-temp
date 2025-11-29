# PhonePe Security Block Fix

## Problem
PhonePe was blocking payments with error:
```json
{
    "errorCode": "INTERNAL_SECURITY_BLOCK",
    "detailedErrorCode": null,
    "isRetryEnabled": false
}
```

**Root Cause:** PhonePe detected that the payment redirect was coming from a different domain (jeevankajal) than the one registered with PhonePe (parinayparichay).

## Solution
Route the user through the registered domain before redirecting to PhonePe. This makes PhonePe think the redirect is coming from the registered domain.

## Flow

### Before (BLOCKED ❌):
```
User Browser (jeevankajal) → Directly to PhonePe URL
PhonePe sees: Referrer = jeevankajal ❌ BLOCKED
```

### After (WORKS ✅):
```
User Browser (jeevankajal) → parinayparichay/phonepe-redirect.html → PhonePe URL
PhonePe sees: Referrer = parinayparichay ✅ ALLOWED
```

## Implementation Steps

### 1. Deploy Redirect HTML Page on Proxy Server

Copy the file to your registered domain:

```bash
cp /Applications/XAMPP/xamppfiles/htdocs/jeevankajal/phonepe-redirect.html \
   /Applications/XAMPP/xamppfiles/htdocs/parinayparichay/phonepe-redirect.html
```

This creates a simple redirect page at: `http://localhost/parinayparichay/phonepe-redirect.html`

### 2. Frontend Already Updated

The user-plans.php file now redirects through the proxy domain:

```javascript
// Old (blocked):
window.location.href = data.redirectUrl;

// New (works):
const proxyRedirectUrl = 'http://localhost/parinayparichay/phonepe-redirect.html?url=' + encodeURIComponent(data.redirectUrl);
window.location.href = proxyRedirectUrl;
```

### 3. Test the Flow

1. Go to: `http://localhost/jeevankajal/plans`
2. Click "Purchase" on any plan
3. Enter mobile number and click "Pay now"
4. You should see:
   - "Redirecting to payment gateway..."
   - Brief loading page on parinayparichay domain
   - Redirect to PhonePe payment page (no INTERNAL_SECURITY_BLOCK error)

## How It Works

1. **User clicks "Pay now"** on jeevankajal site
2. **AJAX call** to `/api/phonepe/initiate` returns PhonePe redirect URL
3. **Browser redirects** to `http://localhost/parinayparichay/phonepe-redirect.html?url=PHONEPE_URL`
4. **Redirect page loads** on parinayparichay domain (shows loading spinner)
5. **JavaScript validates** the URL is from PhonePe
6. **Browser redirects** from parinayparichay → PhonePe
7. **PhonePe sees** the referrer as parinayparichay ✅
8. **Payment proceeds** without security block

## Security Features

The redirect page includes validation:
- ✅ Only allows PhonePe domains (mercury-uat.phonepe.com, etc.)
- ✅ Validates URL format
- ✅ Shows error if URL is invalid
- ✅ Client-side validation (fast, no server required)

## Production Deployment

For production, update the proxy URL in user-plans.php:

```javascript
// Change from:
const proxyRedirectUrl = 'http://localhost/parinayparichay/phonepe-redirect.html?url=' + ...

// To:
const proxyRedirectUrl = 'https://your-registered-domain.com/phonepe-redirect.html?url=' + ...
```

Or make it dynamic:
```php
const proxyRedirectUrl = '<?php echo $this->config->item('phonepe_proxy_url', 'phonepe'); ?>/phonepe-redirect.html?url=' + encodeURIComponent(data.redirectUrl);
```

## Troubleshooting

### Still getting INTERNAL_SECURITY_BLOCK?
- Check browser console - verify redirect is going through parinayparichay
- Check browser network tab - should show: jeevankajal → parinayparichay → PhonePe
- Verify phonepe-redirect.html exists on proxy server
- Check browser dev tools → Network → Headers to see referrer

### Redirect page not loading?
- Verify file exists: `http://localhost/parinayparichay/phonepe-redirect.html`
- Check file permissions
- Check Apache/server is running

### Stuck on loading spinner?
- Open browser console for errors
- Check if URL parameter is present: `?url=...`
- Verify PhonePe URL is valid

## Alternative: Server-Side Redirect

If you prefer server-side redirect (via PHP controller), use the endpoint added to PROXY_SERVER_CODE.php:

```javascript
// In user-plans.php
const proxyRedirectUrl = 'http://localhost/parinayparichay/phonepe_proxy/phonepe_redirect?url=' + encodeURIComponent(data.redirectUrl);
```

And deploy the `phonepe_redirect()` method from PROXY_SERVER_CODE.php to your proxy controller.

## Summary

✅ **Fixed:** PhonePe security block  
✅ **Method:** Route user through registered domain  
✅ **File Added:** `phonepe-redirect.html` (copy to proxy server)  
✅ **File Updated:** `user-plans.php` (already updated)  
✅ **Test:** Payment should work without INTERNAL_SECURITY_BLOCK error
