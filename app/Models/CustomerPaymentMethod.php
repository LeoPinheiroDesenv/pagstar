<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class CustomerPaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'payment_method_id',
    ];


    public function paymentMethod(): belongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id', 'id');
    }
}
