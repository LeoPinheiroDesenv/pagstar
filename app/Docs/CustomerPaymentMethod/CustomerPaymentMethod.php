<?php

namespace App\Docs\CustomerPaymentMethod;

/**
 * @OA\Schema(
 *     schema="CustomerPaymentMethod",
 *     @OA\Property(property="id", type="integer", example=3),
 *     @OA\Property(property="name", type="string", example="Cartão de Débito"),
 *     @OA\Property(property="slug", type="string", example="debit"),
 *     @OA\Property(property="transparent", type="integer", example=1),
 *     @OA\Property(property="payment_handler_id", type="integer", example=2),
 *     @OA\Property(
 *         property="payment_handler",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=2),
 *         @OA\Property(property="name", type="string", example="API Mercado Pago"),
 *         @OA\Property(property="slug", type="string", example="api-mercado-pago"),
 *     ),
 * )
 */
class CustomerPaymentMethod
{}
