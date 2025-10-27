<?php

namespace App\Docs\PaymentMethod;

/**
 * @OA\Schema(
 *     description="Método de pagamento disponíveis na aplicação",
 *     title="PaymentMethod",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Mercado Pago"),
 *     @OA\Property(property="slug", type="string", example="interface"),
 *     @OA\Property(property="transparent", type="integer", example=0),
 *     @OA\Property(property="payment_handler_id", type="integer", example=1),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-09-19T14:41:50.000000Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2023-09-19T14:41:50.000000Z"),
 *     @OA\Property(
 *         property="payment_handler",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="name", type="string", example="Plataforma Mercado Pago"),
 *         @OA\Property(property="slug", type="string", example="mercado-pago"),
 *     )
 * )
 */
class PaymentMethod
{}
