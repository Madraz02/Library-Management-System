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
        DB::statement("ALTER TABLE borrow_requests CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected', 'borrowed', 'returned') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE borrow_requests CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected', 'returned') DEFAULT 'pending'");
    }
};
