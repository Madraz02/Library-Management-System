<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrow_requests', function (Blueprint $table) {
            $table->string('contact');            // Contact number
            $table->string('location');           // Location (library name)
            
            $table->date('return_date');         // Return date
            $table->text('reason');              // Reason for borrowing
            // $table->enum('status', ['pending', 'approved', 'rejected', 'returned'])->default('pending');  // Borrow request status
        });
    }

    public function down(): void
    {
        Schema::table('borrow_requests', function (Blueprint $table) {
            $table->dropColumn(['contact', 'location', 'pickup_date', 'return_date', 'reason', 'status']);
        });
    }
};
