<?php

namespace App\Docs\PaymentMethod;

/**
 * @OA\Get(
 *     path="/api/payment-methods",
 *     security={{"token":{}}},
 *     summary="Recuperar todos os meios de pagamento",
 *     description="Recuperar todos os meios de pagamento disponíveis no broker",
 *     operationId="allPaymentMethod",
 *     tags={"PaymentMethod"},
 *     @OA\Response(
 *         response=200,
 *         description="Resposta em caso de sucesso",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/PaymentMethod")
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Erro interno",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/InternalServerError")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Não autorizado",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/Unauthorized")
 *         )
 *     )
 * )
 */
class Definitions
{}
