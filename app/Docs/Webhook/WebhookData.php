<?php

namespace App\Docs\Webhook;

/**
 * @OA\Schema(
 *     description="Dados que são enviados no webhook após o processamento da solicitação para criar um pagamento",
 *     title="WebhookData",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=5),
 *     @OA\Property(property="value", type="string", example="100.01"),
 *     @OA\Property(property="external_id", type="string", example="1001"),
 *     @OA\Property(property="idempotence", type="string", example="29e684c7-a17d-4eef-af71-ffa8b33d3697"),
 *     @OA\Property(property="payment_method_id", type="integer", example=6),
 *     @OA\Property(property="payment_handler_id", type="integer", example=3),
 *     @OA\Property(property="customer_id", type="integer", example=203),
 *     @OA\Property(property="payment_status_id", type="integer", example=4),
 *     @OA\Property(property="responsible_name", type="string", example="Igor Santos Siqueira"),
 *     @OA\Property(property="responsible_document", type="string", example="12044761602"),
 *     @OA\Property(property="handler_id", type="string", example="b3f8a8bf-202f-4d6f-b4d1-e0a683aa4be8"),
 *     @OA\Property(property="installments", type="integer", example=2),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-09-25T13:10:08.000000Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2023-09-25T13:10:08.000000Z"),
 *     @OA\Property(
 *         property="payment_method",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=6),
 *         @OA\Property(property="name", type="string", example="Cartão de Crédito"),
 *         @OA\Property(property="slug", type="string", example="credit"),
 *         @OA\Property(property="transparent", type="integer", example=1),
 *     ),
 *     @OA\Property(
 *         property="payment_handler",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=3),
 *         @OA\Property(property="name", type="string", example="onz"),
 *         @OA\Property(property="slug", type="string", example="onz"),
 *     ),
 *     @OA\Property(
 *         property="customer",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=203),
 *         @OA\Property(property="name", type="string", example="Micaela Franco Neto"),
 *         @OA\Property(property="url", type="string", example="http://www.rezende.com.br/harum-eos-cumque-veniam-voluptatem-ipsa-laborum-assumenda"),
 *     ),
 *     @OA\Property(
 *         property="payment_status",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=4),
 *         @OA\Property(property="name", type="string", example="payment_confirmed"),
 *     ),
 * )
 */
class WebhookData
{}
