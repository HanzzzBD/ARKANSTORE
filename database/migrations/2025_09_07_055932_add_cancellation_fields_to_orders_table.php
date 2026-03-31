<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add cancellation fields
            $table->text('cancellation_reason')->nullable()->after('payment_note');
            $table->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
            $table->string('cancelled_by')->nullable()->after('cancelled_at'); // 'user' or 'admin'
        });
        
        // Update enum to include 'cancelled' status
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'ready', 'completed', 'cancelled') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Remove cancellation fields
            $table->dropColumn(['cancellation_reason', 'cancelled_at', 'cancelled_by']);
        });
        
        // Revert enum to original values
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'ready', 'completed') DEFAULT 'pending'");
    }
};
