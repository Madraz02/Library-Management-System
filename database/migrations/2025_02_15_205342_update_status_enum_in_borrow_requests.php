<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update the enum to include 'overdue'
        Schema::table('borrow_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue'])->default('pending')->change();
        });
    }

    public function down(): void
    {
        // Revert the enum change in case of rollback
        Schema::table('borrow_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned'])->default('pending')->change();
        });
    }
};
