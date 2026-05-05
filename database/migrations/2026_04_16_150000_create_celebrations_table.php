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
        Schema::create('celebrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('unique_id')->unique();
            
            // Basic Information
            $table->string('title');
            $table->string('lock_message')->nullable();
            $table->string('slug')->unique();
            $table->enum('celebration_type', [
                'birthday', 'anniversary', 'valentine', 'wedding', 
                'engagement', 'graduation', 'promotion', 'baby_shower', 
                'retirement', 'mother_day', 'father_day', 'christmas', 'new_year', 'other'
            ]);
            
            // Messages
            $table->text('love_message');
            $table->text('yes_message');
            $table->text('no_message');
            
            // Icon
            $table->string('icon')->default('bi bi-heart-fill');
            
            // Colors
            $table->string('primary_color')->default('#ff6b9d');
            $table->string('secondary_color')->default('#c44569');
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('uuid');
            $table->index('unique_id');
            $table->index('celebration_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('celebrations');
    }
};
