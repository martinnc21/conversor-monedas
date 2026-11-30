<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExchangeController extends Controller
{
    /**
     * Tasa fija: CLP por cada USD (solo para fines de esta actividad).
     */
    private const EXCHANGE_RATE = 950;

    /**
     * Monto máximo permitido en CLP.
     */
    private const MAX_AMOUNT = 100000000;

    /**
     * GET /api/exchange-rate
     * Retorna la tasa de cambio utilizada.
     */
    public function rate(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'from' => 'CLP',
            'to' => 'USD',
            'exchange_rate' => self::EXCHANGE_RATE,
        ], 200);
    }

    /**
     * POST /api/convert
     * Convierte un monto en CLP a USD.
     */
    public function convert(Request $request): JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                // "bail" detiene la validación en la primera regla que falle
                'amount' => [
                    'bail',
                    'required',
                    'numeric',
                    'integer',
                    'gt:0',
                    'max:' . self::MAX_AMOUNT,
                ],
            ],
            [
                'amount.required' => 'El monto es obligatorio.',
                'amount.numeric' => 'El monto debe ser numérico.',
                'amount.integer' => 'El monto debe ser un número entero de pesos chilenos.',
                'amount.gt' => 'El monto debe ser mayor a cero.',
                'amount.max' => 'El monto no puede superar los $100.000.000 CLP.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('amount'),
            ], 422);
        }

        $amountClp = (int) $request->input('amount');
        $amountUsd = round($amountClp / self::EXCHANGE_RATE, 2);

        return response()->json([
            'success' => true,
            'amount_clp' => $amountClp,
            'amount_usd' => $amountUsd,
            'exchange_rate' => self::EXCHANGE_RATE,
        ], 200);
    }
}
