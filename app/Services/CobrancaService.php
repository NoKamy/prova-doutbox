<?php

namespace App\Services;

use App\Services\AutenticacaoService;

class CobrancaService {
    protected $autenticacaoService;

    public function __construct() {
        $this->autenticacaoService = new AutenticacaoService();
    }

    public function criarCobranca($valor) {
        $accessToken = $this->autenticacaoService->getToken(env('NUVENDE_CLIENT_ID'), env('NUVENDE_CLIENT_SECRET'), env('NUVENDE_BASE_URL'));
        if ($accessToken == null) {
            return 'Falha ao gerar token de acesso.';
        }
        $txid = uniqid();
        $baseUrl = env('NUVENDE_BASE_URL');
        $acountId = env('NUVENDE_ACCOUNT_ID');
        $chavePix = env('NUVENDE_CHAVE_PIX');

        $dadosCobranca = "{
                            'chave': '$chavePix',
                            'nomeRecebedor': 'Pedro',
                            'valor': {
                                'original': '$valor'
                            },
                            'devedor': {
                                'nome': 'Maria',
                                'cpf': '40352056053'
                            }
                            'calendario': {
                                'expiracao': '3600'
                            },
                        }";

        try {
            $curl = curl_init();
            curl_setopt_array($curl, array(
            CURLOPT_URL => "$baseUrl/api/v2/cobranca/cob/$txid",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $dadosCobranca,
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer $accessToken",
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
                "Account-Id: $acountId"
                ),
            ),
        );

            $response = curl_exec($curl);
            curl_close($curl);
            if ($response === false) {
                echo 'Erro cURL: ' . curl_error($curl);
            } else {
                echo 'Resposta: ' . $response;
            }

            return $response;
            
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