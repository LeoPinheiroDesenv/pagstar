<?php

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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name',200);
            $table->string('slug',20);
            $table->boolean('transparent')->default(true);
            $table->foreignIdFor(PaymentHandler::class,'payment_handler_id')->nullable();
            $table->foreign('payment_handler_id')->references('id')->on('payment_handlers')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
