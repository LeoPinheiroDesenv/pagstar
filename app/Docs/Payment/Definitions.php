<?php

namespace App\Docs\Payment;

/**
 * @OA\Post(
 *     tags={"Payment"},
 *     operationId="PaymentStore",
 *     path="/api/payments",
 *     security={{"token":{}}},
 *     summary="Criar um pagamento. O processamento é feito de forma assíncrono e após sua conclusão ou falha um webhook será feito para o cliente solicitante",
 *     @OA\RequestBody(
 *         request="PaymentRequest",
 *         description="O dados que serão enviados no (POST)webhook podem ser vistos na seção Schemas - WebhookData",
 *         required=true,
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="value", type="string", example="100.01"),
 *             @OA\Property(property="external_id", type="string", example="1001"),
 *             @OA\Property(property="idempotence", type="string", example="29e684c7-a17d-4eef-af71-ffa8b33d3688"),
 *             @OA\Property(property="payment_method_id", type="integer", example=6),
 *             @OA\Property(property="responsible_name", type="string", example="Igor Santos Siqueira"),
 *             @OA\Property(property="responsible_document", type="string", example="12044761602"),
 *             @OA\Property(property="installments", type="integer", example=2),
 *             @OA\Property(
 *                 property="payment_card",
 *                 type="object",
 *                 @OA\Property(property="card_number", type="string", example="0000000000000000"),
 *                 @OA\Property(property="holder_name", type="string", example="Cartão Simulado"),
 *                 @OA\Property(property="expiration_date", type="string", example="01/2031"),
 *                 @OA\Property(property="security_code", type="string", example="011"),
 *                 @OA\Property(property="brand", type="string", example="master"),
 *             ),
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Sucesso",
 *          @OA\JsonContent(
 *              type="object",
 *              @OA\Property(property="message", type="string", example="Request accepted. Processing is underway.")
 *          )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Erro interno",
 *         @OA\JsonContent(
 *             type="object",
 *             ref="#/components/schemas/InternalServerError"
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Não autorizado",
 *         @OA\JsonContent(
 *             type="object",
 *             ref="#/components/schemas/Unauthorized"
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Sua requisição pode estar mal formada. A resposta pode variar dependendo dos campos não enviados ou enviados de forma incorreta",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(
 *                 property="name",
 *                 type="array",
 *                 @OA\Items(type="string", example="The name field is required."),
 *             ),
 *             @OA\Property(
 *                 property="password",
 *                 type="array",
 *                 @OA\Items(type="string", example="The password field confirmation does not match.")
 *             )
 *         )
 *     )
 * )
 **/
class Definitions
{}
