<?php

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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
        
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', [
                'COD',
                'DANA',
                'QRIS',
                'SHOPEEPAY',
                'SEABANK',
                'BRI',
                'BCA'
            ])->default('COD')->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
        
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->default('COD')->after('phone');
        });
    }
};
