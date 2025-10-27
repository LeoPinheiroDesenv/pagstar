<?php

namespace App\Docs\Customer;

/**
 *
 *  @OA\Get(
 *      tags={"Customer"},
 *      operationId="CustomerIndex",
 *      path="/api/customers",
 *      security={{"token":{}}},
 *      summary="Lista todos os clientes ativos na aplicação",
 *      @OA\Response(
 *          response=200,
 *          description="Sucesso",
 *          @OA\JsonContent(
 *              type="array",
 *              @OA\Items(ref="#/components/schemas/CustomerPaymentMethod")
 *          )
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="Erro interno",
 *          @OA\JsonContent(
 *              type="array",
 *              @OA\Items(ref="#/components/schemas/InternalServerError")
 *          )
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Não autorizado",
 *          @OA\JsonContent(
 *              type="array",
 *              @OA\Items(ref="#/components/schemas/Unauthorized")
 *          )
 *      )
 *  )
 *  CustomerIndex
 *  @OA\Get(
 *      tags={"Customer"},
 *      operationId="CustomerShow",
 *      path="/api/customers/{id}",
 *      security={{"token":{}}},
 *      summary="Devolve um cliente usando sua chave primária",
 *      @OA\Parameter(
 *          name="id",
 *          description="Identificador do cliente",
 *          in="path",
 *          required=true,
 *          @OA\Schema(
 *              type="integer",
 *              example="1",
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Sucesso",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Customer"
 *          )
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="Erro interno",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/InternalServerError"
 *          )
 *      ),
 *      @OA\Response(
 *          response=404,
 *          description="Não encontrado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/NotFound"
 *          )
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Não autorizado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Unauthorized"
 *          )
 *      )
 *  )
 *  @OA\Post(
 *      tags={"Customer"},
 *      operationId="CustomerStore",
 *      path="/api/customers",
 *      security={{"token":{}}},
 *      summary="Crie um novo cliente que poderá utilizar os recursos da aplicação",
 *      @OA\RequestBody(
 *          request="Pet",
 *          description="O campo url será utilizado posteriormente no recurso post de wehbook para notificar um cliente da conclusão ou falha na criação de um pagamento",
 *          required=true,
 *          @OA\JsonContent(
 *              type="object",
 *              @OA\Property(property="name", type="string", example="Vestibular"),
 *              @OA\Property(property="url", type="string", example="https://api.vestibular.com.br"),
 *              @OA\Property(property="email", type="string", example="desenvolvimento@desenvolvimento.com.br"),
 *              @OA\Property(property="password", type="string", example="123"),
 *              @OA\Property(property="password_confirmation", type="string", example="123")
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Sucesso",
 *          @OA\JsonContent(
 *                type="object",
 *               ref="#/components/schemas/Customer",
 *          )
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="Erro interno",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/InternalServerError"
 *          )
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Não autorizado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Unauthorized"
 *          )
 *      ),
 *       @OA\Response(
 *          response=422,
 *          description="Sua requisição pode estar mal formada. A resposta pode varias dependendo dos campos não enviados ou enviados de forma incorreta",
 *          @OA\JsonContent(
 *              type="object",
 *              @OA\Property(
 *                  property="name",
 *                  type="array",
 *                  @OA\Items(type="string", example="The name field is required."),
 *              ),
 *              @OA\Property(
 *                  property="password",
 *                  type="array",
 *                  @OA\Items(type="string", example="The password field confirmation does not match.")
 *              )
 *          )
 *      )
 *   )
 *  @OA\Patch(
 *      tags={"Customer"},
 *      operationId="CustomerUpdate",
 *      path="/api/customers/{id}",
 *      security={{"token":{}}},
 *      summary="Atualize os dados de um cliente específico",
 *      @OA\Parameter(
 *          name="id",
 *          description="Identificador do cliente",
 *          in="path",
 *          required=true,
 *          @OA\Schema(
 *              type="integer",
 *              example="1",
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="Sucesso",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Customer"
 *          )
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="Erro interno",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/InternalServerError"
 *          )
 *      ),
 *      @OA\Response(
 *          response=404,
 *          description="Não encontrado",
 *          @OA\JsonContent(
 *               type="object",
 *               ref="#/components/schemas/NotFound"
 *          )
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Não autorizado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Unauthorized"
 *          )
 *      )
 *  )
 *  @OA\Delete(
 *      tags={"Customer"},
 *      operationId="CustomerDelete",
 *      path="/api/customers/{id}",
 *      security={{"token":{}}},
 *      summary="Deleta um cliente específico",
 *      @OA\Parameter(
 *          name="id",
 *          description="Identificador do cliente",
 *          in="path",
 *          required=true,
 *          @OA\Schema(
 *              type="integer",
 *              example="1",
 *          )
 *      ),
 *      @OA\Response(
 *          response=204,
 *          description="Sem conteúdo, mas deletado com sucesso"
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="Erro interno",
 *          @OA\JsonContent(
 *             type="object",
 *             ref="#/components/schemas/InternalServerError"
 *          )
 *      ),
 *      @OA\Response(
 *          response=404,
 *          description="Não encontrado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/NotFound"
 *          )
 *      ),
 *      @OA\Response(
 *          response=401,
 *          description="Não autorizado",
 *          @OA\JsonContent(
 *              type="object",
 *              ref="#/components/schemas/Unauthorized"
 *          )
 *      )
 *  )
 **/
class Definitions
{}
