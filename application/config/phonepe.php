<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| PhonePe integration config
| Replace placeholders with real merchant credentials and endpoints.
| The signing/verification algorithm here uses HMAC-SHA256 by default.
| Adjust the implementation in `Phonepe_lib` if PhonePe requires a different scheme.
*/

// Environment & credentials
// $config['phonepe_env'] = 'production'; // sandbox|production
// $config['phonepe_env'] = 'production'; // sandbox|production
$config['phonepe_env'] = 'sandbox'; // sandbox|production

// Your PhonePe production credentials (as per working reference code)
// $config['phonepe_client_id'] = 'SU2504251905004295395371';
// $config['phonepe_client_secret'] = '2a1e1926-8d1a-49a4-a3c2-f157b7ea4e55';
$config['phonepe_client_id'] = 'M2248NJIV0LT5_2511231752';
$config['phonepe_client_secret'] = 'YWQzYmQyNDYtODFkMy00NmEyLTg4ZDktYmYzODIzY2E0ZGNi';
$config['phonepe_client_version'] = '1'; // Client Version

// API URLs - Checkout API (OAuth-based)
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

// Proxy Mode Configuration
// Set to true to use proxy URL (registered domain) for payment processing
$config['phonepe_use_proxy'] = true;

// The registered domain URL that will handle PhonePe API calls
$config['phonepe_proxy_url'] = 'http://localhost/parinayparichay'; // Replace with actual registered URL

// Proxy endpoints
$config['phonepe_proxy_initiate_endpoint'] = '/api/phonepe/proxy-initiate';
$config['phonepe_proxy_callback_endpoint'] = '/api/phonepe/proxy-callback';
