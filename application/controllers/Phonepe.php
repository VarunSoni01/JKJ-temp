<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Phonepe_model');
        $this->load->model('User_model');
        $this->load->library('Phonepe_lib');
        $this->load->helper('url');
        $this->output->set_content_type('application/json');
    }

    /**
     * POST /api/phonepe/initiate
     * body: { amount, merchantOrderId (optional), customer: {name,email,phone}, message (optional) }
     */
    public function initiate()
    {
        try {
            // Parse input
            $input = json_decode(trim(file_get_contents('php://input')), true);
            if (empty($input) || !isset($input['amount'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'amount is required'));
                return;
            }

            $amount = intval($input['amount']);
            $merchantOrderId = !empty($input['merchantOrderId']) ? $input['merchantOrderId'] : 'ORDER_' . time();
            $customer = isset($input['customer']) ? $input['customer'] : array();
            $message = isset($input['message']) ? $input['message'] : 'Payment for order ' . $merchantOrderId;
            $userNumber = isset($customer['mobile']) ? $customer['mobile'] : '';

            if (empty($userNumber)) {
                http_response_code(400);
                echo json_encode(array('error' => 'Customer phone number is required'));
                return;
            }

            // Redirect URL - where PhonePe will redirect user after payment
            $redirectUrl = site_url('api/phonepe/callback');

            // Call PhonePe initiate API via library
            $result = $this->phonepe_lib->initiate_payment($merchantOrderId, $amount, $redirectUrl, $customer);

            // Check if token or payment failed
            if (!$result['success']) {
                $errorMsg = isset($result['error']) ? $result['error'] : 'Payment initiation failed';
                $httpCode = isset($result['http_code']) ? $result['http_code'] : 500;

                http_response_code($httpCode);
                echo json_encode(array(
                    'success' => false,
                    'error' => $errorMsg,
                    'details' => $result,
                    'debug' => array(
                        'merchantOrderId' => $merchantOrderId,
                        'amount' => $amount,
                        'redirectUrl' => $redirectUrl,
                        'customer' => $customer
                    )
                ));
                return;
            }

            // Parse successful response
            $httpCode = $result['http_code'];
            $responseData = isset($result['response']) ? $result['response'] : array();
            $redirectPaymentUrl = isset($responseData['redirectUrl']) ? $responseData['redirectUrl'] : null;

            log_message('debug', 'PhonePe Payment Response: ' . json_encode($responseData));

            // Store transaction in database
            $phonepeTxnId = null; // Use merchant order ID as txn ID
            $this->Phonepe_model->insert_transaction($merchantOrderId, $amount, $responseData, $phonepeTxnId, $redirectPaymentUrl, $userNumber);
            $this->Phonepe_model->update_transaction_status($merchantOrderId, 'PENDING', $responseData, $phonepeTxnId, $redirectPaymentUrl, $userNumber);

            // Return redirect URL to frontend
            if (!empty($redirectPaymentUrl)) {
                echo json_encode(array(
                    'success' => true,
                    'merchantOrderId' => $merchantOrderId,
                    'redirectUrl' => $redirectPaymentUrl,
                    'message' => 'Payment initiated successfully. Redirect user to payment page.'
                ));
            } else {
                http_response_code(400);
                echo json_encode(array(
                    'success' => false,
                    'error' => 'No redirect URL received from PhonePe',
                    'merchantOrderId' => $merchantOrderId,
                    'response' => $responseData
                ));
            }
        } catch (Exception $e) {
            // Handle exceptions
            log_message('error', 'PhonePe Payment Initiation Error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array(
                'success' => false,
                'error' => 'Error initiating payment: ' . $e->getMessage()
            ));
        }
    }

    /**
     * GET/POST /api/phonepe/callback
     * PhonePe redirects user here after payment. Get status from URL params.
     */
    public function callback()
    {
        // Reset content type to HTML for rendering view
        $this->output->set_content_type('text/html');

        $input = $this->input->get();

        if (empty($input)) {
            echo json_encode(['status' => 'error', 'message' => 'No data received']);
            exit;
        }

        $data = $input;
        $data['txnid'] = $data['txnId'] ?? null;

        // Main Execution
        $token = $this->getToken();
        if ($token) {
            $txnid = $data['txnid'] ?? null;

            if (!$txnid) {
                echo json_encode(["error" => "Transaction ID missing"]);
                exit;
            }

            $statusResponse = $this->checkStatus($token, $txnid);

            if (isset($statusResponse['orderId'])) {
                $orderData = $statusResponse;
                $userNumber = isset($orderData['metaInfo']['phone']) ? $orderData['metaInfo']['phone'] : null;
                // Update transaction status in DB
                $this->Phonepe_model->update_transaction_status(
                    $txnid,
                    $orderData['state'],
                    $orderData,
                    $orderData['orderId'] ?? null,
                    $orderData['instrumentUrl'] ?? null,
                    $orderData['metaInfo']['phone'] ?? null
                );

                $accountType = isset($orderData['metaInfo']['account_type']) ? $orderData['metaInfo']['account_type'] : 'standard';

                // Prepare data for payment result view
                $amount = isset($orderData['amount']) ? $orderData['amount'] : null;
                // $amount = $amount ? ($amount >= 1000 ? $amount / 100 : $amount) : null; // Convert paise to rupees if needed
                // $amount = 
                $viewData = array(
                    'merchantOrderId' => $txnid,
                    'amount' => $amount,
                    'transactionId' => isset($orderData['orderId']) ? $orderData['orderId'] : null
                );


                if ($orderData['state'] == 'COMPLETED') {
                    $viewData['success'] = true;
                    $viewData['planId'] = isset($orderData['metaInfo']['plan_id']) ? $orderData['metaInfo']['plan_id'] : null;

                    // Handle user plan subscription
                    if ($userNumber) {
                        if ($this->User_model->user_exists($userNumber)) {
                            // User exists - extend plan by 1 year
                            $this->User_model->extend_user_plan($userNumber);
                        } else {
                            // New user - create with 1 year plan
                            $plan_expiry = date('Y-m-d H:i:s', strtotime('+1 year'));
                            $this->User_model->create_user_with_plan($userNumber, $plan_expiry);
                        }

                        // Generate and update unique token for user
                        $token = $this->User_model->generate_user_token();
                        $updateUserToken = $this->User_model->update_user_token($userNumber, $token);
                        $userTokenTable = $this->User_model->insert_usertoken_entry($token, $userNumber);
                        if ($token) {
                            $viewData['userToken'] = $token;
                        }
                        $viewData['userNumber'] = $userNumber;
                        $viewData['isVerified'] = true;
                        $viewData['verificationTime'] = date('Y-m-d H:i:s');
                        $viewData['expiryTime'] = date('Y-m-d H:i:s', strtotime('+1 year'));
                    }

                    $this->load->view('user/payment-result', $viewData);
                } else if ($orderData['state'] == 'FAILED') {
                    $viewData['success'] = false;
                    $viewData['error'] = isset($orderData['error']) ? $orderData['error'] : 'Payment was not successful. Please try again.';
                    $this->load->view('user/payment-result', $viewData);
                } else if ($orderData['state'] == 'PENDING') {
                    $viewData['success'] = false;
                    $viewData['error'] = 'Payment is still pending. Please wait or contact support.';
                    $this->load->view('user/payment-result', $viewData);
                }
            } else {
                echo json_encode(["error" => "Invalid response from PhonePe"]);
            }
        } else {
            echo json_encode(["error" => "Failed to get access token"]);
        }
    }


    /**
     * Helper method to get PhonePe access token
     */
    private function getToken()
    {
        $result = $this->phonepe_lib->get_access_token();
        if ($result['success'] && isset($result['access_token'])) {
            return $result['access_token'];
        }
        return false;
    }

    /**
     * Helper method to check payment status from PhonePe
     */
    private function checkStatus($token, $merchantOrderId)
    {
        $result = $this->phonepe_lib->check_status($merchantOrderId);

        // Check if API call was successful and response exists
        if ($result['success'] && isset($result['response'])) {
            // Return the response regardless of payment state
            // The callback method will handle COMPLETED/FAILED/PENDING states
            return $result['response'];
        }

        return null;
    }
}
