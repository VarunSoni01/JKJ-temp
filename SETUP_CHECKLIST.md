# PhonePe Proxy Integration - Quick Setup Checklist

## ✅ Setup Steps

### On Your NEW SITE (Current Site - jeevankajal)

- [x] **Step 1**: Proxy configuration added to `application/config/phonepe.php`
  - Proxy mode enabled
  - Proxy URL configured
  - Proxy endpoints defined

- [x] **Step 2**: Proxy support added to `application/libraries/Phonepe_lib.php`
  - Auto-detects proxy mode
  - Routes requests through registered domain
  - Handles responses from proxy

- [x] **Step 3**: Controller already supports proxy mode (no changes needed)
  - Initiate method works with proxy
  - Callback method works with proxy
  
- [ ] **Step 4**: Update proxy URL in config
  ```php
  // In application/config/phonepe.php
  $config['phonepe_proxy_url'] = 'https://your-actual-registered-domain.com';
  ```

### On Your REGISTERED DOMAIN (Proxy Server)

- [ ] **Step 1**: Deploy the proxy controller
  - Copy `PROXY_SERVER_CODE.php` contents
  - Save as `application/controllers/Phonepe_proxy.php` on registered domain
  
- [ ] **Step 2**: Configure security settings
  - Update allowed domains in `verify_source()` method
  - Add your new site's domain to `$allowedDomains` array
  
- [ ] **Step 3**: Add routes (in `application/config/routes.php`)
  ```php
  $route['api/phonepe/proxy-initiate'] = 'phonepe_proxy/proxy_initiate';
  $route['api/phonepe/proxy-callback'] = 'phonepe_proxy/proxy_callback';
  ```

- [ ] **Step 4**: Create database table (Optional but recommended)
  ```sql
  CREATE TABLE `phonepe_proxy_urls` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `merchant_order_id` varchar(100) NOT NULL,
    `return_url` text NOT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `merchant_order_id` (`merchant_order_id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ```
  
- [ ] **Step 5**: Enable database storage in proxy controller
  - Uncomment database code in `store_return_url()` method
  - Uncomment database code in `get_return_url()` method

- [ ] **Step 6**: Test proxy endpoints
  - Test: `https://registered-domain.com/api/phonepe/proxy-initiate`
  - Test: `https://registered-domain.com/api/phonepe/proxy-callback`

## 🧪 Testing

### 1. Test Connectivity
```bash
# From your new site server
curl -X POST https://your-registered-domain.com/api/phonepe/proxy-initiate \
  -H "Content-Type: application/json" \
  -H "X-Source-Domain: your-new-domain.com" \
  -d '{"test": "connection"}'
```

### 2. Test Payment Flow
1. Go to your new site payment page
2. Initiate a test payment
3. Check logs on both sites:
   - New site: `application/logs/log-*.php`
   - Registered domain: `application/logs/log-*.php`
4. Complete payment on PhonePe
5. Verify redirect back to new site
6. Check callback processing

### 3. Check Log Messages
Look for these in logs:

**On NEW SITE:**
```
Using proxy mode for payment initiation: https://...
Proxy Payment Data: {...}
Proxy Payment Response (200): {...}
Using proxy mode for status check: https://...
```

**On REGISTERED DOMAIN:**
```
Proxy: Received payment request for order: ORDER_...
Proxy: Return URL: https://...
Proxy: PhonePe redirect for txn: ORDER_...
Proxy: Redirecting to: https://...
```

## 🔒 Security Recommendations

1. **Use HTTPS only** - Never use HTTP for proxy communication
2. **Add IP whitelist** (optional) - Restrict to your new site's IP
3. **Enable proxy key** - Uncomment key verification in proxy controller
4. **Monitor logs** - Watch for unauthorized access attempts
5. **Use database storage** - More reliable than sessions
6. **Add rate limiting** - Prevent abuse

## 🔄 Payment Flow Diagram

```
USER → [New Site] → Initiate Payment
         ↓
[New Site] → POST /proxy-initiate → [Registered Domain]
         ↓
[Registered Domain] → PhonePe API (Get Token)
         ↓
[Registered Domain] → PhonePe API (Create Payment)
         ↓
[Registered Domain] → Response with redirectUrl → [New Site]
         ↓
[New Site] → Redirect User → PhonePe Payment Page
         ↓
USER completes payment on PhonePe
         ↓
PhonePe → Redirect → [Registered Domain]/proxy-callback?txnId=...
         ↓
[Registered Domain] → Redirect → [New Site]/callback?txnId=...
         ↓
[New Site] → GET /proxy-callback?merchantOrderId=... → [Registered Domain]
         ↓
[Registered Domain] → PhonePe Status API
         ↓
[Registered Domain] → Status Response → [New Site]
         ↓
[New Site] → Display Payment Result → USER
```

## 📝 Configuration Files Reference

### New Site Configuration
```php
// application/config/phonepe.php
$config['phonepe_use_proxy'] = true;
$config['phonepe_proxy_url'] = 'https://your-registered-domain.com';
```

### Registered Domain Configuration
```php
// application/controllers/Phonepe_proxy.php
$allowedDomains = array(
    'your-new-domain.com'
);
$expectedKey = 'your-shared-secret-key';
```

## 🚨 Troubleshooting

### Issue: "Unauthorized domain"
- Check X-Source-Domain header is being sent
- Verify domain is in $allowedDomains array
- Check for typos in domain name

### Issue: "Return URL not found"
- Enable database storage instead of session
- Check session configuration on registered domain
- Verify merchantOrderId matches exactly

### Issue: "Connection timeout"
- Check firewall settings
- Verify HTTPS is working
- Increase CURLOPT_TIMEOUT value

### Issue: Payment works but callback fails
- Check registered domain's PhonePe callback URL
- Verify return URL is stored correctly
- Check redirect logic in proxy controller

## 🎯 When Everything Works

You should see:
- ✅ Payment initiated on new site
- ✅ Processed through registered domain
- ✅ User redirected to PhonePe
- ✅ Payment completed
- ✅ User redirected back to new site
- ✅ Status retrieved successfully
- ✅ Payment result displayed correctly

## 🔮 Future: Direct Integration

When PhonePe verifies your new domain:
1. Set `$config['phonepe_use_proxy'] = false;`
2. Update PhonePe credentials in new site config
3. Test direct integration
4. Remove proxy code from registered domain (optional)
