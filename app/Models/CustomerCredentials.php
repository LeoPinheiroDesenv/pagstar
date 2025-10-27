<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerCredentials extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'payment_handler_id',
        'client_id',
        'client_secret',
        'pix_key',
        'certificate',
        'certificate_key',
        'webhook_success'
    ];

    public function paymentHandler(): BelongsTo
    {
        return $this->belongsTo(PaymentHandler::class,'payment_handler_id','id');
    }
}
