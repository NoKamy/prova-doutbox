<?php

namespace App\Services;

class AutenticacaoService {

    protected $token;

    public function __construct() {

    }

    public function getToken($clientId, $clientSecret, $baseUrl) {
        try {
            $credentials = base64_encode($clientId.":".$clientSecret);
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
            CURLOPT_URL => "$baseUrl/api/v2/auth/login?scope=kyc.background-check.natural-person%20kyc.background-check.legal-person%20cob.write%20cob.read%20webhooks.read%20webhooks.write%20merchants.read%20merchants.write%20terminals.read%20terminals.write%20transactions.read%20transactions.write&grant_type=client_credentials",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                "Authorization: Basic $credentials",
                'Content-Type: application/x-www-form-urlencoded'
                ),
            ));

            $response = (array)json_decode(curl_exec($curl));
            curl_close($curl);

            $this->token = $response['access_token'];
            
            return $this->token;
            
        }  catch(Exception $e) {

            trigger_error(sprintf(
            'Curl failed with error #%d: %s',
            $e->getCode(), $e->getMessage()),
            E_USER_ERROR);
        } finally {
            if (is_resource($curl)) {
                curl_close($curl);
            }
        }
    }
}