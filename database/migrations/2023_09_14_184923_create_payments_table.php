<?php

use App\Models\Customer;
use App\Models\PaymentHandler;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->decimal('value', 10, 2);
            $table->string('external_id',255);
            $table->string('idempotence',255)->unique();
            $table->foreignIdFor(PaymentMethod::class,'payment_method_id');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods');
            $table->foreignIdFor(PaymentHandler::class,'payment_handler_id');
            $table->foreign('payment_handler_id')->references('id')->on('payment_handlers');
            $table->foreignIdFor(Customer::class,'customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreignIdFor(PaymentStatus::class,'payment_status_id');
            $table->foreign('payment_status_id')->references('id')->on('payment_statuses');
            $table->string('responsible_name',255);
            $table->string('responsible_document',20);
            $table->string('handler_id',255)->nullable();
            $table->integer('installments')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
