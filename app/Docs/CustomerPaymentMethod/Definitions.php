<?php

namespace App\Docs\CustomerPaymentMethod;

/**
 * @OA\Get(
 *     tags={"CustomerPaymentMethod"},
 *     operationId="CustomerPaymentMethodIndex",
 *     path="/api/customer-payment-methods",
 *     security={{"token":{}}},
 *     summary="Lista todos os métodos de pagamento selecionados por um determinado cliente",
 *     @OA\Response(
 *         response=200,
 *         description="Sucesso",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/CustomerPaymentMethod")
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
 *
 * @OA\Post(
 *     tags={"CustomerPaymentMethod"},
 *     operationId="CustomerPaymentMethodStore",
 *     path="/api/customer-payment-methods",
 *     security={{"token":{}}},
 *     summary="Define quais métodos de pagamento um cliente seleciona para utilizar, utilizando a chave primária do meio de pagamento.",
 *     @OA\RequestBody(
 *         request="CustomerPaymentMethodRequest",
 *         description="Você deve enviar uma array com a chave primária do método de pagamento que deseja selecionar.Toda vez que uma lista for enviada a lista antiga será removida e a nova inserida.",
 *         required=true,
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(
 *                 property="payment_method",
 *                 type="array",
 *                 @OA\Items(
 *                     type="object",
 *                     @OA\Property(property="id", type="integer", example=3)
 *                 )
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Sucesso",
 *         @OA\JsonContent(
 *             type="object",
 *             ref="#/components/schemas/CustomerPaymentMethod",
 *         )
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
 */
class Definitions
{}
