<?php

namespace App\Repositories\PaymentStatus;

use stdClass;

interface PaymentStatusRepositoryInterface
{

    CONST GENERATED    = 1; // Payment generated, awaiting processing
    CONST NOT_FINISHED = 2; // Failed to process (internal error or handler failure)
    CONST AUTHORIZED   = 3; // Payment authorized, but not yet captured (no charge made)
    CONST CONFIRMED    = 4; // Payment confirmed, approved and charged (success)
    CONST DENIED       = 5; // Payment denied (rejected by provider, bank or fraud)
    CONST VOIDED       = 6; // Payment voided (cancelled before being charged)
    CONST REFUNDED     = 7; // Payment refunded (cancelled after being charged, voluntarily)
    CONST PENDING      = 8; // Payment pending (waiting for action, ex.: boleto unpaid)
    CONST ABORTED      = 9; // Payment aborted (manual cancellation or technical timeout)
    CONST CHARGEDBACK  = 10; // Payment charged back (forced reversal by card issuer/bank)

    public function getAll():array;
    public function findOrFail(int $id):stdClass;
}
