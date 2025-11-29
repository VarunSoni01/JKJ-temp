<?php

/**
 * PhonePe Proxy Controller
 * 
 * Deploy this code on your REGISTERED DOMAIN
 * This acts as a bridge between your new site and PhonePe API
 * 
 * Instructions:
 * 1. Copy this code to your registered domain's CodeIgniter controller
 * 2. Name it: application/controllers/Phonepe_proxy.php
 * 3. Ensure PhonePe credentials are configured on registered domain
 * 4. Create the routes or access via: /phonepe_proxy/proxy_initiate and /phonepe_proxy/proxy_callback
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe_proxy extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // IMPORTANT: If your registered domain uses a different config file name
        // The library path should match your structure. For example:
        // If library is in: application/libraries/jkj/Phonepe_lib.php
        // Then use: $this->load->library('jkj/Phonepe_lib');

        // Load the PhonePe library (adjust path as needed)
        $this->load->library('jkj/Phonepe_lib');
        $this->load->helper('url');
        $this->load->database();

        // Security: Verify request is from your new domain
        $this->verify_source();
    }

    /**
     * Verify the request is coming from your authorized domain
     */
    private function verify_source()
    {
        $allowedDomains = array(
            'your-new-domain.com',
            'localhost' // For testing
        );

        $sourceDomain = isset($_SERVER['HTTP_X_SOURCE_DOMAIN']) ? $_SERVER['HTTP_X_SOURCE_DOMAIN'] : '';

        // Optional: Check proxy key for additional security
        $proxyKey = isset($_SERVER['HTTP_X_PROXY_KEY']) ? $_SERVER['HTTP_X_PROXY_KEY'] : '';
        $expectedKey = 'your-shared-secret-key'; // Change this!

        if (!in_array($sourceDomain, $allowedDomains)) {
            log_message('error', 'Unauthorized proxy request from: ' . $sourceDomain);
            http_response_code(403);
            echo json_encode(array('error' => 'Unauthorized domain'));
            exit;
        }

        // Uncomment to enable key verification
        // if ($proxyKey !== $expectedKey) {
        //     log_message('error', 'Invalid proxy key from: ' . $sourceDomain);
        //     http_response_code(403);
        //     echo json_encode(array('error' => 'Invalid key'));
        //     exit;
        // }
    }

    /**
     * POST /api/phonepe/proxy-initiate
     * Receives payment request from your new site
     * Processes with PhonePe API
     * Returns payment URL
     */
    public function proxy_initiate()
    {
        $this->output->set_content_type('application/json');

        try {
            // Get request data from your new site
            $input = json_decode(file_get_contents('php://input'), true);

            if (empty($input)) {
                http_response_code(400);
                echo json_encode(array('error' => 'No input data received'));
                return;
            }

            $merchantOrderId = isset($input['merchantOrderId']) ? $input['merchantOrderId'] : null;
            $amount = isset($input['amount']) ? $input['amount'] : null;
            $customer = isset($input['customer']) ? $input['customer'] : array();
            $returnUrl = isset($input['returnUrl']) ? $input['returnUrl'] : null;

            if (!$merchantOrderId || !$amount || !$returnUrl) {
                http_response_code(400);
                echo json_encode(array('error' => 'Missing required fields'));
                return;
            }

            log_message('debug', 'Proxy: Received payment request for order: ' . $merchantOrderId);
            log_message('debug', 'Proxy: Return URL: ' . $returnUrl);

            // Store the return URL so we can redirect back after payment
            $this->store_return_url($merchantOrderId, $returnUrl);

            // Set callback to THIS domain (registered domain)
            $callbackUrl = site_url('api/phonepe/proxy-callback');

            // Process payment with PhonePe using this domain's library
            $result = $this->phonepe_lib->initiate_payment(
                $merchantOrderId,
                $amount,
                $callbackUrl,
                $customer
            );

            log_message('debug', 'Proxy: Payment initiation result: ' . json_encode($result));

            // Return the response to your new site
            if ($result['success']) {
                echo json_encode($result);
            } else {
                http_response_code(500);
                echo json_encode($result);
            }
        } catch (Exception $e) {
            log_message('error', 'Proxy: Payment initiation error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array('error' => 'Payment initiation failed: ' . $e->getMessage()));
        }
    }

    /**
     * GET /api/phonepe/proxy-callback
     * Handles two scenarios:
     * 1. PhonePe redirect after payment (has txnId) - redirect user back to your site
     * 2. Status check from your site (has merchantOrderId) - return status data
     */
    public function proxy_callback()
    {
        $merchantOrderId = $this->input->get('merchantOrderId');
        $txnId = $this->input->get('txnId');

        log_message('debug', 'Proxy callback: merchantOrderId=' . $merchantOrderId . ' txnId=' . $txnId);

        // Case 1: Status check request from your new site
        if ($merchantOrderId && !$txnId) {
            $this->handle_status_check($merchantOrderId);
            return;
        }

        // Case 2: PhonePe redirect after payment
        if ($txnId) {
            $this->handle_phonepe_redirect($txnId);
            return;
        }

        // No valid parameters
        http_response_code(400);
        echo json_encode(array('error' => 'Missing required parameters'));
    }

    /**
     * Handle status check request from your new site
     */
    private function handle_status_check($merchantOrderId)
    {
        $this->output->set_content_type('application/json');

        try {
            log_message('debug', 'Proxy: Status check for order: ' . $merchantOrderId);

            // Get payment status from PhonePe
            $result = $this->phonepe_lib->check_status($merchantOrderId);

            if ($result['success'] && isset($result['response'])) {
                echo json_encode($result['response']);
            } else {
                http_response_code(500);
                echo json_encode(array('error' => 'Status check failed', 'details' => $result));
            }
        } catch (Exception $e) {
            log_message('error', 'Proxy: Status check error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array('error' => 'Status check failed: ' . $e->getMessage()));
        }
    }

    /**
     * Handle PhonePe redirect after payment completion
     */
    private function handle_phonepe_redirect($txnId)
    {
        try {
            log_message('debug', 'Proxy: PhonePe redirect for txn: ' . $txnId);

            // Get the stored return URL for this transaction
            $returnUrl = $this->get_return_url($txnId);

            if ($returnUrl) {
                // Redirect user back to your new site with transaction ID
                log_message('debug', 'Proxy: Redirecting to: ' . $returnUrl . '?txnId=' . $txnId);
                redirect($returnUrl . '?txnId=' . $txnId);
            } else {
                // Return URL not found - this shouldn't happen
                log_message('error', 'Proxy: Return URL not found for txn: ' . $txnId);
                echo '<h2>Payment Completed</h2>';
                echo '<p>Transaction ID: ' . htmlspecialchars($txnId) . '</p>';
                echo '<p>Error: Unable to redirect back to merchant site. Please contact support.</p>';
            }
        } catch (Exception $e) {
            log_message('error', 'Proxy: Redirect error: ' . $e->getMessage());
            echo '<h2>Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>';
        }
    }

    /**
     * Store return URL in database or session
     * This is needed to redirect back to your new site after payment
     */
    private function store_return_url($merchantOrderId, $returnUrl)
    {
        // Method 1: Session (simple but may not persist)
        $this->session->set_userdata('return_' . $merchantOrderId, $returnUrl);

        // Method 2: Database (more reliable - recommended)
        // Uncomment and adjust table name as needed
        /*
        $this->db->insert('phonepe_proxy_urls', array(
            'merchant_order_id' => $merchantOrderId,
            'return_url' => $returnUrl,
            'created_at' => date('Y-m-d H:i:s')
        ));
        */

        log_message('debug', 'Proxy: Stored return URL for ' . $merchantOrderId);
    }

    /**
     * Retrieve return URL from database or session
     */
    private function get_return_url($merchantOrderId)
    {
        // Method 1: Session
        $returnUrl = $this->session->userdata('return_' . $merchantOrderId);

        // Method 2: Database (uncomment if using database storage)
        /*
        $query = $this->db->get_where('phonepe_proxy_urls', array(
            'merchant_order_id' => $merchantOrderId
        ));
        
        if ($query->num_rows() > 0) {
            $returnUrl = $query->row()->return_url;
            
            // Clean up old record
            $this->db->delete('phonepe_proxy_urls', array('merchant_order_id' => $merchantOrderId));
        }
        */

        // Clear session data
        $this->session->unset_userdata('return_' . $merchantOrderId);

        return $returnUrl;
    }

    /**
     * GET /phonepe-redirect
     * Simple redirect endpoint to forward user to PhonePe payment page
     * This ensures PhonePe sees the redirect coming from the registered domain
     */
    public function phonepe_redirect()
    {
        $redirectUrl = $this->input->get('url');

        if (empty($redirectUrl)) {
            show_error('Missing redirect URL', 400);
            return;
        }

        // Validate URL is a PhonePe URL
        $parsedUrl = parse_url($redirectUrl);
        $allowedHosts = array('mercury-uat.phonepe.com', 'mercury.phonepe.com', 'api.phonepe.com', 'api-preprod.phonepe.com');

        if (!isset($parsedUrl['host']) || !in_array($parsedUrl['host'], $allowedHosts)) {
            show_error('Invalid redirect URL', 400);
            return;
        }

        log_message('debug', 'Proxy: Redirecting user to PhonePe: ' . $redirectUrl);

        // Redirect user to PhonePe
        redirect($redirectUrl);
    }
}
/**
 * DATABASE TABLE (Optional but recommended)
 * Create this table on your registered domain's database:
 * 
 * CREATE TABLE `phonepe_proxy_urls` (
 *   `id` int(11) NOT NULL AUTO_INCREMENT,
 *   `merchant_order_id` varchar(100) NOT NULL,
 *   `return_url` text NOT NULL,
 *   `created_at` datetime NOT NULL,
 *   PRIMARY KEY (`id`),
 *   UNIQUE KEY `merchant_order_id` (`merchant_order_id`),
 *   KEY `created_at` (`created_at`)
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 * 
 * Add cleanup cron job to delete old entries:
 * DELETE FROM phonepe_proxy_urls WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY);
 */
