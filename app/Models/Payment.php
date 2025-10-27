<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'value',
        'external_id',
        'idempotence',
        'payment_method_id',
        'payment_handler_id',
        'customer_id',
        'payment_status_id',
        'responsible_name',
        'responsible_document',
        'handler_id',
        'installments',
        'payment_key',
        'expiration_date',
        'due_date'
    ];

    public function paymentMethod():belongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function paymentHandler():belongsTo
    {
        return $this->belongsTo(PaymentHandler::class);
    }

    public function customer():belongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function paymentStatus():belongsTo
    {
        return $this->belongsTo(PaymentStatus::class);
    }

}
