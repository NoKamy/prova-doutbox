<?php

namespace App\Http\Controllers;

use App\Services\CobrancaService;
use Illuminate\Http\Request;

class CobrancaController extends Controller
{
    protected $cobrancaService;

    public function __construct() {
        $this->cobrancaService = new CobrancaService();
    }

    public function criarCobranca(Request $request)
    {
        $campos = $request->validate(
            ['valor' => 'required']
        );

        $qrCode = $this->cobrancaService->criarCobranca($campos['valor']);
        return $qrCode;
    }

}
