<?php

namespace App\Docs;

/**
 * @OA\SecurityScheme(
 *     securityScheme="token",
 *     type="apiKey",
 *     name="Authorization",
 *     in="header"
 * )
 * @OA\Info(
 *     description="Documentação com os principais endpoint necessários para utilizar a solução de pagamento.",
 *     version="1.0.0",
 *     title="Broker Pagamento",
 *     @OA\Contact(
 *         email="igor.siqueira@grupomulticap.com.br"
 *     )
 * )
 * @OA\Server(
 *     description="LocalHost",
 *     url="http://localhost:8000/"
 * )
 * @OA\Tag(
 *     name="Customer",
 *     description="Softwares que vão consumir o serviço",
 * )
 * @OA\Tag(
 *     name="PaymentMethod",
 *     description="Formas/meios para realizar pagamento",
 * )
 * @OA\Tag(
 *     name="CustomerPaymentMethod",
 *     description="Formas/meios para realizar pagamento selecionadas por um determinado cliente",
 * )
 * @OA\Tag(
 *     name="Payment",
 *     description="Pagamento que foi criados conforma a solicitação de um determinado cliente",
 * )
 * @OA\ExternalDocumentation(
 *     description="Sobre a ferramenta de documentação",
 *     url="http://swagger.io"
 * )
 */
class Generator
{
}
