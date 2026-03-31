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
        // Drop the existing enum column
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
        
        // Recreate the enum column with MIDTRANS added
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', [
                'COD',
                'MIDTRANS',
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
        // Drop the column
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
        
        // Recreate the original enum column without MIDTRANS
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
};
