<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentHandler extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'name',
        'slug',
        'webhook_secret',
        'webhook_auto_config'
    ];

    public function PaymentMethod(): HasMany
    {
        return $this->hasMany(PaymentMethod::class, 'payment_handler_id', 'id');
    }
}
