<?php

use App\Models\Customer;
use App\Models\PaymentHandler;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Customer::class,'customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreignIdFor(PaymentHandler::class,'payment_handler_id');
            $table->foreign('payment_handler_id')->references('id')->on('payment_handlers');
            $table->string('client_id');
            $table->string('client_secret');
            $table->string('pix_key')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_credentials');
    }
};
