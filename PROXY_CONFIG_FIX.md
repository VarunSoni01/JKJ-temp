# PhonePe Proxy Configuration Fix

## 🔴 Problem Identified

Your proxy server at `parinayparichay` is loading a config file named `jkj-phonepe.php` instead of `phonepe.php`, and the credentials are not being loaded properly.

**Error from logs:**
```
Config file loaded: /Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/config/jkj-phonepe.php
PhonePe Config Loaded: env=sandbox client_id=   <-- EMPTY!
PhonePe Token Error: <url> malformed
```

## ✅ Solution Steps

### Step 1: Check Config File on Proxy Server (parinayparichay)

Navigate to your registered domain and check which config file exists:
```bash
ls -la /Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/config/*phonepe*
```

You likely have: `jkj-phonepe.php`

### Step 2: Verify PhonePe Credentials in Proxy Config

Open: `/Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/config/jkj-phonepe.php`

**Ensure it has these settings:**
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

$config['phonepe_env'] = 'sandbox'; // or 'production'

$config['phonepe_client_id'] = 'M2248NJIV0LT5_2511231752';
$config['phonepe_client_secret'] = 'YWQzYmQyNDYtODFkMy00NmEyLTg4ZDktYmYzODIzY2E0ZGNi';
$config['phonepe_client_version'] = '1';

$config['phonepe_token_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/oauth/token',
    'production' => 'https://api.phonepe.com/apis/identity-manager/v1/oauth/token'
);

$config['phonepe_checkout_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/checkout/v2/pay',
    'production' => 'https://api.phonepe.com/apis/pg/checkout/v2/pay'
);

$config['phonepe_verify_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/checkout/v2/status',
    'production' => 'https://api.phonepe.com/apis/pg/checkout/v2/status'
);
```

### Step 3: Update Phonepe_lib.php on Proxy Server

The library on your proxy server needs to load the correct config file.

**Option A - Rename config file (Easiest)**
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/config/
mv jkj-phonepe.php phonepe.php
```

**Option B - Update library to load custom config**

Edit: `/Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/libraries/Phonepe_lib.php`

Change:
```php
public function __construct()
{
    $this->CI = &get_instance();
    $this->CI->config->load('phonepe', TRUE);  // <-- Change this line
```

To:
```php
public function __construct()
{
    $this->CI = &get_instance();
    $this->CI->config->load('jkj-phonepe', TRUE);  // <-- Use your custom config name
```

### Step 4: Update Proxy Controller Constructor

Edit: `/Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/controllers/Phonepe_proxy.php`

Add config loading before library:
```php
public function __construct()
{
    parent::__construct();
    
    // Load custom config file first
    $this->config->load('jkj-phonepe', TRUE);
    
    // Then load library
    $this->load->library('Phonepe_lib');
    
    $this->load->helper('url');
    $this->load->database();
    
    $this->verify_source();
}
```

### Step 5: Test Configuration

Create a test endpoint to verify config is loaded:

**Create:** `/Applications/XAMPP/xamppfiles/htdocs/parinayparichay/test-phonepe-config.php`

```php
<?php
// Quick config test
require_once 'system/core/CodeIgniter.php';

// Load config
$config = [];
include 'application/config/jkj-phonepe.php';

echo "<h2>PhonePe Configuration Test</h2>";
echo "<pre>";
echo "Environment: " . ($config['phonepe_env'] ?? 'NOT SET') . "\n";
echo "Client ID: " . ($config['phonepe_client_id'] ?? 'NOT SET') . "\n";
echo "Client Secret: " . (isset($config['phonepe_client_secret']) ? substr($config['phonepe_client_secret'], 0, 10) . '...' : 'NOT SET') . "\n";
echo "Token URL (sandbox): " . ($config['phonepe_token_urls']['sandbox'] ?? 'NOT SET') . "\n";
echo "</pre>";
```

Access: `http://localhost/parinayparichay/test-phonepe-config.php`

## 🎯 Quick Fix Commands

```bash
# Navigate to proxy server
cd /Applications/XAMPP/xamppfiles/htdocs/parinayparichay

# Backup current config
cp application/config/jkj-phonepe.php application/config/jkj-phonepe.php.bak

# Option 1: Rename to standard name (recommended)
mv application/config/jkj-phonepe.php application/config/phonepe.php

# OR Option 2: Copy the correct config from jeevankajal
cp /Applications/XAMPP/xamppfiles/htdocs/jeevankajal/application/config/phonepe.php \
   application/config/jkj-phonepe.php
```

## 🔍 Verify After Fix

Test the proxy initiate endpoint:
```bash
curl -X POST http://localhost/parinayparichay/api/phonepe/proxy-initiate \
  -H "Content-Type: application/json" \
  -H "X-Source-Domain: localhost" \
  -d '{
    "merchantOrderId": "TEST_123",
    "amount": 100,
    "customer": {"mobile": "9999999999", "name": "Test User"},
    "returnUrl": "http://localhost/jeevankajal/api/phonepe/callback"
  }'
```

**Expected Success Response:**
```json
{
  "success": true,
  "http_code": 200,
  "response": {
    "redirectUrl": "https://..."
  }
}
```

**If you still see errors**, check:
1. Config file exists and has correct values
2. Client ID and secret are not empty
3. URL arrays are properly formatted
4. Library is loading the correct config file name

## 📝 Summary

**Root Cause:** Config file mismatch between library expectation (`phonepe.php`) and actual file (`jkj-phonepe.php`)

**Fix:** Either rename config file to standard name, OR update library/controller to load custom config name

**Test:** Verify client_id is not empty in logs after fix
