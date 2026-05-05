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
        Schema::create('celebration_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('celebration_id')->constrained('celebrations')->onDelete('cascade');
            
            // Message details
            $table->string('message_type'); // 'title', 'body', 'custom'
            $table->text('message_text');
            $table->string('emoji')->nullable();
            
            // Ordering
            $table->integer('order')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('celebration_messages');
    }
};
