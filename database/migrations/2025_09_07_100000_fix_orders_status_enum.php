<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure the orders.status enum contains all statuses used by the app
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','ready','completed','cancelled') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to previous enum values (without 'cancelled')
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','ready','completed') NOT NULL DEFAULT 'pending'");
    }
};



