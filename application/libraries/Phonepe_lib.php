<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe_lib
{
    protected $CI;
    protected $env;
    protected $client_id;
    protected $client_secret;
    protected $client_version;
    protected $token_urls;
    protected $checkout_urls;
    protected $verify_urls;
    protected $use_proxy;
    protected $proxy_url;
    protected $proxy_initiate_endpoint;
    protected $proxy_callback_endpoint;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->config->load('phonepe', TRUE);

        $this->env              = $this->CI->config->item('phonepe_env', 'phonepe') ?: 'sandbox';
        $this->client_id        = $this->CI->config->item('phonepe_client_id', 'phonepe') ?: '';
        $this->client_secret    = $this->CI->config->item('phonepe_client_secret', 'phonepe') ?: '';
        $this->client_version   = $this->CI->config->item('phonepe_client_version', 'phonepe') ?: '1';
        $this->token_urls       = $this->CI->config->item('phonepe_token_urls', 'phonepe') ?: array();
        $this->checkout_urls    = $this->CI->config->item('phonepe_checkout_urls', 'phonepe') ?: array();
        $this->verify_urls      = $this->CI->config->item('phonepe_verify_urls', 'phonepe') ?: array();

        // Proxy configuration
        $this->use_proxy                = $this->CI->config->item('phonepe_use_proxy', 'phonepe') ?: false;
        $this->proxy_url                = $this->CI->config->item('phonepe_proxy_url', 'phonepe') ?: '';
        $this->proxy_initiate_endpoint  = $this->CI->config->item('phonepe_proxy_initiate_endpoint', 'phonepe') ?: '/api/phonepe/proxy-initiate';
        $this->proxy_callback_endpoint  = $this->CI->config->item('phonepe_proxy_callback_endpoint', 'phonepe') ?: '/api/phonepe/proxy-callback';

        log_message('debug', 'PhonePe Config Loaded: env=' . $this->env . ' client_id=' . $this->client_id . ' use_proxy=' . ($this->use_proxy ? 'true' : 'false'));
    }

    public function get_token_url()
    {
        return isset($this->token_urls[$this->env]) ? $this->token_urls[$this->env] : '';
    }

    public function get_checkout_url()
    {
        return isset($this->checkout_urls[$this->env]) ? $this->checkout_urls[$this->env] : '';
    }

    public function get_verify_url()
    {
        return isset($this->verify_urls[$this->env]) ? $this->verify_urls[$this->env] : '';
    }

    // Get OAuth access token
    public function get_access_token()
    {
        $tokenUrl = $this->get_token_url();

        $postData = http_build_query(array(
            'client_id' => $this->client_id,
            'client_version' => $this->client_version,
            'client_secret' => $this->client_secret,
            'grant_type' => 'client_credentials'
        ));

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $tokenUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'PhonePe Token Error: ' . $error);
            return array('success' => false, 'error' => $error);
        }

        $result = json_decode($response, true);

        if ($httpCode === 200 && isset($result['access_token'])) {
            log_message('debug', 'PhonePe Access Token obtained successfully');
            return array('success' => true, 'access_token' => $result['access_token']);
        }

        log_message('error', 'PhonePe Token Response: ' . $response);
        return array('success' => false, 'error' => 'Failed to get access token', 'response' => $result);
    }

    // Initiate payment with OAuth token or proxy
    public function initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
        // If proxy mode is enabled, forward request to proxy URL
        if ($this->use_proxy) {
            return $this->proxy_initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer);
        }

        // Get access token first
        $tokenResult = $this->get_access_token();

        if (!$tokenResult['success']) {
            return array(
                'success' => false,
                'error' => 'Token generation failed',
                'details' => $tokenResult
            );
        }

        $accessToken = $tokenResult['access_token'];

        // Convert amount to paise
        $amt = (int)$amount;
        if ($amt < 1000) {
            $amt = $amt * 100;
        }

        // Extract customer details
        $userId = isset($customer['userId']) ? $customer['userId'] : 'USER' . time();
        $username = isset($customer['name']) ? $customer['name'] : 'Guest';
        $phone = isset($customer['mobile']) ? $customer['mobile'] : '9999999999';
        $accountType = isset($customer['accountType']) ? $customer['accountType'] : 'basic';

        // Build payment payload
        $paymentData = array(
            'merchantOrderId' => $merchantOrderId,
            'amount' => $amt,
            'expireAfter' => 1500,
            'metaInfo' => array(
                'user_id' => (string)$userId,
                'username' => $username,
                'phone' => $phone,
                'account_type' => $accountType
            ),
            'paymentFlow' => array(
                'type' => 'PG_CHECKOUT',
                'message' => 'Payment for ' . $merchantOrderId,
                'merchantUrls' => array(
                    'redirectUrl' => $callbackUrl . '?txnId=' . $merchantOrderId
                )
            )
        );

        $paymentJson = json_encode($paymentData);
        $checkoutUrl = $this->get_checkout_url();

        log_message('debug', 'PhonePe Checkout URL: ' . $checkoutUrl);
        log_message('debug', 'PhonePe Payment Data: ' . $paymentJson);

        // Make payment request
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $checkoutUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $paymentJson,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: O-Bearer ' . $accessToken
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'PhonePe Payment Error: ' . $error);
            return array(
                'success' => false,
                'error' => $error,
                'http_code' => $httpCode
            );
        }

        log_message('debug', 'PhonePe Payment Response: ' . $response);

        $responseData = json_decode($response, true);

        return array(
            'success' => $httpCode === 200,
            'http_code' => $httpCode,
            'response' => $responseData,
            'raw_response' => $response
        );
    }

    // Check payment status from PhonePe or proxy
    public function check_status($merchantOrderId)
    {
        // If proxy mode is enabled, forward request to proxy URL
        if ($this->use_proxy) {
            return $this->proxy_check_status($merchantOrderId);
        }

        // Get access token
        $tokenResult = $this->get_access_token();

        if (!$tokenResult['success']) {
            return array(
                'success' => false,
                'error' => 'Token generation failed'
            );
        }

        $accessToken = $tokenResult['access_token'];

        // Build status check URL: /checkout/v2/order/{txnId}/status
        $baseUrl = ($this->env === 'production')
            ? 'https://api.phonepe.com/apis/pg/checkout/v2/order/'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox/checkout/v2/order/';

        $statusUrl = $baseUrl . urlencode($merchantOrderId) . '/status';

        log_message('debug', 'PhonePe Status Check URL: ' . $statusUrl);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $statusUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: O-Bearer ' . $accessToken
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'PhonePe Status Check Error: ' . $error);
            return array('success' => false, 'error' => $error);
        }

        log_message('debug', 'PhonePe Status Response (' . $httpCode . '): ' . $response);

        $responseData = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', 'PhonePe Status Invalid JSON: ' . $response);
            return array(
                'success' => false,
                'http_code' => $httpCode,
                'raw_response' => $response,
                'response' => array('message' => 'Invalid JSON response')
            );
        }

        return array(
            'success' => $httpCode === 200 && isset($responseData['orderId']),
            'http_code' => $httpCode,
            'response' => $responseData
        );
    }

    // Proxy method to initiate payment through registered domain
    private function proxy_initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
        $proxyUrl = rtrim($this->proxy_url, '/') . $this->proxy_initiate_endpoint;

        log_message('debug', 'Using proxy mode for payment initiation: ' . $proxyUrl);

        // Prepare data to send to proxy
        $postData = array(
            'merchantOrderId' => $merchantOrderId,
            'amount' => $amount,
            'callbackUrl' => $callbackUrl,
            'customer' => $customer,
            'returnUrl' => site_url('api/phonepe/callback') // Where proxy should redirect back
        );

        $jsonData = json_encode($postData);
        log_message('debug', 'Proxy Payment Data: ' . $jsonData);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $proxyUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'X-Source-Domain: ' . $_SERVER['HTTP_HOST']
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => 30
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'Proxy Payment Error: ' . $error);
            return array(
                'success' => false,
                'error' => 'Proxy connection error: ' . $error,
                'http_code' => 0
            );
        }

        log_message('debug', 'Proxy Payment Response (' . $httpCode . '): ' . $response);

        $responseData = json_decode($response, true);

        // Proxy returns: {success: true, http_code: 200, response: {orderId, redirectUrl, ...}}
        // We need to extract the actual PhonePe response from inside
        if ($httpCode === 200 && isset($responseData['response'])) {
            // Return the nested PhonePe response directly
            return array(
                'success' => isset($responseData['success']) ? $responseData['success'] : true,
                'http_code' => isset($responseData['http_code']) ? $responseData['http_code'] : $httpCode,
                'response' => $responseData['response'],
                'raw_response' => $response
            );
        }

        return array(
            'success' => $httpCode === 200,
            'http_code' => $httpCode,
            'response' => $responseData,
            'raw_response' => $response
        );
    }

    // Proxy method to check status through registered domain
    private function proxy_check_status($merchantOrderId)
    {
        $proxyUrl = rtrim($this->proxy_url, '/') . $this->proxy_callback_endpoint;
        $statusUrl = $proxyUrl . '?merchantOrderId=' . urlencode($merchantOrderId);

        log_message('debug', 'Using proxy mode for status check: ' . $statusUrl);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $statusUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'X-Source-Domain: ' . $_SERVER['HTTP_HOST']
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => 30
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'Proxy Status Check Error: ' . $error);
            return array(
                'success' => false,
                'error' => 'Proxy connection error: ' . $error
            );
        }

        log_message('debug', 'Proxy Status Response (' . $httpCode . '): ' . $response);

        $responseData = json_decode($response, true);

        return array(
            'success' => $httpCode === 200 && isset($responseData['orderId']),
            'http_code' => $httpCode,
            'response' => $responseData
        );
    }
}
