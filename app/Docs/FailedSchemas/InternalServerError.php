<?php

namespace App\Docs\FailedSchemas;

/**
 *  @OA\Schema(
 *      description="Falha interna do servidor",
 *      title="Internal Server Error",
 *      @OA\Property(property="message", type="string", example="Internal Server Error")
 *  )
 */
class InternalServerError
{}
