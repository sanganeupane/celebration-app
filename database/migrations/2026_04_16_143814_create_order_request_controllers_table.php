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
        Schema::create('order_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('unique_id')->unique();
            
            // Contact Information
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            
            // Celebration Relationship
            $table->foreignId('celebration_id')->nullable()->constrained('celebrations')->onDelete('cascade');
            
            // Celebration Details
            $table->enum('celebration_type', ['birthday', 'anniversary', 'wedding', 'engagement', 'graduation', 'promotion', 'baby_shower', 'retirement', 'other']);
            $table->date('celebration_date');
            $table->text('celebration_description')->nullable();
            
            // Payment Information
            $table->enum('payment_type', ['credit_card', 'debit_card', 'upi', 'netbanking', 'wallet', 'bank_transfer']);
            $table->decimal('amount', 10, 2);
            
            // Image Paths
            $table->string('qr_image')->nullable();
            $table->string('payment_screenshot')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('uuid');
            $table->index('unique_id');
            $table->index('celebration_id');
            $table->index('celebration_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_request_controllers');
    }
};
