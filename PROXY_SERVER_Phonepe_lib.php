<?php

/**
 * PhonePe Library for Proxy Server (parinayparichay)
 * 
 * IMPORTANT: This version is configured to work with 'jkj-phonepe' config file
 * 
 * Deploy this to: /Applications/XAMPP/xamppfiles/htdocs/parinayparichay/application/libraries/jkj/Phonepe_lib.php
 * 
 * Key Changes from standard version:
 * 1. Loads config as 'jkj-phonepe'
 * 2. Reads config items from 'jkj-phonepe' array (not 'phonepe')
 * 3. Does NOT include proxy mode (this IS the proxy server)
 */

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

    public function __construct()
    {
        $this->CI = &get_instance();

        // Load the custom config file name
        $this->CI->config->load('jkj-phonepe', TRUE);

        // IMPORTANT: Use 'jkj-phonepe' as the second parameter to match the loaded config
        $this->env              = $this->CI->config->item('phonepe_env', 'jkj-phonepe') ?: 'sandbox';
        $this->client_id        = $this->CI->config->item('phonepe_client_id', 'jkj-phonepe') ?: '';
        $this->client_secret    = $this->CI->config->item('phonepe_client_secret', 'jkj-phonepe') ?: '';
        $this->client_version   = $this->CI->config->item('phonepe_client_version', 'jkj-phonepe') ?: '1';
        $this->token_urls       = $this->CI->config->item('phonepe_token_urls', 'jkj-phonepe') ?: array();
        $this->checkout_urls    = $this->CI->config->item('phonepe_checkout_urls', 'jkj-phonepe') ?: array();
        $this->verify_urls      = $this->CI->config->item('phonepe_verify_urls', 'jkj-phonepe') ?: array();

        log_message('debug', 'PhonePe Config Loaded: env=' . $this->env . ' client_id=' . $this->client_id);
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

    // Initiate payment with OAuth token
    public function initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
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

    // Check payment status from PhonePe
    public function check_status($merchantOrderId)
    {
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
}
