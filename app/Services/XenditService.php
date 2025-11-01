<?php
// app/Services/XenditService.php
namespace App\Services;

use Xendit\Xendit;

class XenditService
{
    function __construct() {
        Xendit::setApiKey(env('API_KEY'));
    }

    public function createInvoice($args) {
        $date = new \DateTime();
        $email = $args['email'] ?? 'invoice+demo@xendit.co';
        $redirectUrl = '';
        $defParams = [
            'external_id' => $args['reference_number'],
            'payer_email' => $email, 
            'description' => 'Kazibufast Networks online payment',
            'failure_redirect_url' => $redirectUrl, 
            'success_redirect_url' => $redirectUrl
        ];


        $data = json_decode(json_encode($args), true);
        $defParams['failure_redirect_url'] = $data['redirect_url'];
        $defParams['success_redirect_url'] = $data['redirect_url'];
        $params = array_merge($defParams, $data);
        $response = [];
        
        try {
            $response = \Xendit\Invoice::create($params);
        } catch (\Throwable $e) {
            $response['message'] = $e->getMessage();
        }

        // logger($response);
        return $response;
    }

    public function getInvoices($args){
        $params = json_decode($args, true);

        if (!is_array($params)) {
            $params = [];
        }
        try {
            $response = \Xendit\Invoice::retrieveAll($params);
        } catch (\Throwable $e) {
            $response['message'] = $e->getMessage();
        }
        return $response;
    }

    public function getInvoice($args){
        try {
            $response = \Xendit\Invoice::retrieve($args);
        } catch (\Throwable $e) {
            $response['message'] = $e->getMessage();
        }
        return $response;
    }
}
