<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_credentials', function (Blueprint $table) {
            $table->string('certificate',150)->after('pix_key')->nullable();
            $table->string('certificate_key',150)->after('certificate')->nullable();
            $table->boolean('webhook_success')->after('certificate_key')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customer_credentials', function (Blueprint $table) {
            $table->dropColumn('certificate');
            $table->dropColumn('certificate_key');
            $table->dropColumn('webhook_success');
        });
    }
};
