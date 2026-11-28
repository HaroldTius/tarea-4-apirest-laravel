<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    private const EXCHANGE_RATE = 950;
    private const MAX_AMOUNT = 100000000;

    public function exchangeRate(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'exchange_rate' => self::EXCHANGE_RATE,
        ], 200);
    }

    public function convert(Request $request): JsonResponse
    {
        $payload = $request->all();
        if (empty($payload) && !empty($request->getContent())) {
            $decoded = json_decode($request->getContent(), true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        $validator = Validator::make($payload, [
            'amount' => [
                'required',
                function ($attribute, $value, $fail) use ($request, $payload) {
                    $amount = $request->input('amount') ?? ($payload['amount'] ?? null);

                    if (!is_int($amount)) {
                        $fail('El campo amount debe ser un número entero de pesos chilenos sin decimales.');
                        return;
                    }

                    if ($amount <= 0) {
                        $fail('El campo amount debe ser un número entero mayor a cero.');
                        return;
                    }

                    if ($amount > self::MAX_AMOUNT) {
                        $fail('El campo amount no puede superar ' . self::MAX_AMOUNT . '.');
                        return;
                    }
                },
            ],
        ], [
            'amount.required' => 'El campo amount es obligatorio y no puede ser nulo.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $amount = (int) ($request->input('amount') ?? $payload['amount']);
        $amountUsd = round($amount / self::EXCHANGE_RATE, 2);

        return response()->json([
            'success' => true,
            'amount_clp' => $amount,
            'amount_usd' => $amountUsd,
            'exchange_rate' => self::EXCHANGE_RATE,
        ], 200);
    }
}
