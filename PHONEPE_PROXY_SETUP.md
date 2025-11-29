# PhonePe Proxy Setup Guide

## Overview
This setup allows you to proxy PhonePe payment requests through your registered domain when PhonePe hasn't verified your new URL yet.

## How It Works

```
[Your Site] → [Registered Domain] → [PhonePe API] → [Registered Domain] → [Your Site]
```

1. Your site sends payment data to the registered domain
2. Registered domain processes payment with PhonePe API
3. PhonePe redirects user to registered domain callback
4. Registered domain redirects back to your site with payment status

## Configuration

### On Your Current Site (This Site)

1. Open `application/config/phonepe.php`
2. Enable proxy mode:
   ```php
   $config['phonepe_use_proxy'] = true;
   $config['phonepe_proxy_url'] = 'https://your-registered-domain.com';
   ```

3. The proxy endpoints are already configured:
   - Initiate: `/api/phonepe/proxy-initiate`
   - Callback: `/api/phonepe/proxy-callback`

### On Registered Domain (Proxy Server)

Create these two endpoints on your registered domain:

#### 1. Proxy Initiate Endpoint: `/api/phonepe/proxy-initiate`

```php
<?php
/**
 * Receives payment initiation request from your new site
 * Processes with PhonePe API
 * Returns payment URL
 */
public function proxy_initiate()
{
    // Get request from your new site
    $input = json_decode(file_get_contents('php://input'), true);
    
    $merchantOrderId = $input['merchantOrderId'];
    $amount = $input['amount'];
    $customer = $input['customer'];
    $returnUrl = $input['returnUrl']; // Your new site callback URL
    
    // Store returnUrl in session/database with merchantOrderId
    // You'll need this to redirect back after payment
    $this->session->set_userdata('return_' . $merchantOrderId, $returnUrl);
    
    // Process payment with PhonePe using YOUR existing code
    // Set callback to THIS domain
    $callbackUrl = site_url('api/phonepe/proxy-callback');
    
    $result = $this->phonepe_lib->initiate_payment(
        $merchantOrderId, 
        $amount, 
        $callbackUrl, 
        $customer
    );
    
    // Return response to your new site
    header('Content-Type: application/json');
    echo json_encode($result);
}
```

#### 2. Proxy Callback Endpoint: `/api/phonepe/proxy-callback`

This endpoint receives the callback from PhonePe and can:
- Return status data when called by your site (GET with merchantOrderId)
- Handle PhonePe redirect and forward to your site (GET with txnId)

```php
<?php
/**
 * Handles PhonePe callback and status checks
 */
public function proxy_callback()
{
    $merchantOrderId = $this->input->get('merchantOrderId');
    $txnId = $this->input->get('txnId');
    
    // Case 1: Status check from your new site
    if ($merchantOrderId && !$txnId) {
        // Get status from PhonePe
        $token = $this->phonepe_lib->get_access_token();
        $statusResponse = $this->phonepe_lib->check_status($merchantOrderId);
        
        header('Content-Type: application/json');
        echo json_encode($statusResponse['response']);
        return;
    }
    
    // Case 2: PhonePe redirect after payment
    if ($txnId) {
        // Get the return URL stored during initiation
        $returnUrl = $this->session->userdata('return_' . $txnId);
        
        if ($returnUrl) {
            // Redirect user back to your new site with txnId
            redirect($returnUrl . '?txnId=' . $txnId);
        } else {
            // Fallback: show error
            echo "Payment completed but return URL not found";
        }
    }
}
```

## Testing

### 1. Enable Proxy Mode
In `application/config/phonepe.php`:
```php
$config['phonepe_use_proxy'] = true;
$config['phonepe_proxy_url'] = 'https://your-registered-domain.com';
```

### 2. Test Payment Flow
1. Initiate payment from your new site
2. Payment data is sent to registered domain
3. Registered domain processes with PhonePe
4. User completes payment on PhonePe
5. PhonePe redirects to registered domain
6. Registered domain redirects user back to your new site
7. Your new site checks status through proxy
8. Your new site displays payment result

### 3. Check Logs
Monitor logs on both sites:
- Your site: `application/logs/`
- Registered domain: `application/logs/`

Look for:
- "Using proxy mode for payment initiation"
- "Using proxy mode for status check"
- Proxy response codes and data

## Security Considerations

1. **Domain Verification**: Add `X-Source-Domain` header check on proxy server
   ```php
   $sourceDomain = $_SERVER['HTTP_X_SOURCE_DOMAIN'];
   if ($sourceDomain !== 'your-new-domain.com') {
       http_response_code(403);
       die('Unauthorized');
   }
   ```

2. **API Key**: Add shared secret between sites
   ```php
   // On your site (sending)
   'X-Proxy-Key: your-secret-key'
   
   // On proxy server (receiving)
   if ($_SERVER['HTTP_X_PROXY_KEY'] !== 'your-secret-key') {
       http_response_code(403);
       die('Invalid key');
   }
   ```

3. **HTTPS Only**: Always use HTTPS for proxy communication

## Troubleshooting

### Payment not initiating
- Check proxy URL is correct and accessible
- Verify proxy endpoints are set up
- Check firewall/CORS settings
- Review logs for connection errors

### Callback not working
- Verify returnUrl is stored correctly on proxy
- Check session/database storage
- Ensure redirect URL is correct
- Check if txnId is passed properly

### Status check failing
- Verify merchantOrderId format
- Check proxy callback endpoint is accessible
- Review PhonePe API logs on registered domain

## Disabling Proxy Mode

When PhonePe verifies your new domain:
```php
$config['phonepe_use_proxy'] = false;
```

Your site will then communicate directly with PhonePe API.
