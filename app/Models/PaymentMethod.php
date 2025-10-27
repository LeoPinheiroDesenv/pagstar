<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'slug',
        'transparent',
        'payment_handler_id'
    ];

    public function paymentHandler(): BelongsTo
    {
        return $this->belongsTo(PaymentHandler::class,'payment_handler_id','id');
    }
     public function customerPaymentMethod():HasMany
     {
         return $this->hasMany(CustomerPaymentMethod::class,'payment_method_id','id');
     }
}
