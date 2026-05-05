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
        Schema::create('celebration_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('celebration_id')->constrained('celebrations')->onDelete('cascade');
            
            // Photo can be either an uploaded file or a URL
            $table->string('photo_path')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('caption')->nullable();
            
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
        Schema::dropIfExists('celebration_photos');
    }
};
