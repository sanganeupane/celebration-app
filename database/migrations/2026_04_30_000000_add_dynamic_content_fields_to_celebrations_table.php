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
        Schema::table('celebrations', function (Blueprint $table) {
            // Subtitle field
            // $table->string('lock_message')->nullable()->after('title');
            $table->string('subtitle')->nullable()->after('title');

            
            // Lock/Password fields
            $table->boolean('is_password_protected')->default(false)->after('personal_message');
            $table->string('password')->nullable()->after('is_password_protected');
            $table->string('lock_message')->nullable()->change();
            
            // Love Zone fields
            $table->string('love_zone_title')->nullable()->after('password');
            $table->text('love_zone_message')->nullable()->after('love_zone_title');
            $table->text('love_zone_quote')->nullable()->after('love_zone_message');
            
            // Music fields
            $table->string('music_title')->nullable()->after('love_zone_quote');
            $table->text('music_list')->nullable()->after('music_title');
            
            // Gallery fields
            $table->string('gallery_title')->nullable()->after('music_list');
            
            // Notes/Message fields
            $table->text('main_message')->nullable()->after('gallery_title');
            $table->string('button_text')->nullable()->after('main_message');
            $table->string('love_statement')->nullable()->after('button_text');
            $table->text('closing_message')->nullable()->after('love_statement');
            $table->text('footer_message')->nullable()->after('closing_message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('celebrations', function (Blueprint $table) {
            $table->dropColumn([
                'is_password_protected',
                'password',
                'love_zone_title',
                'love_zone_message',
                'love_zone_quote',
                'music_title',
                'music_list',
                'gallery_title',
                'main_message',
                'button_text',
                'love_statement',
                'closing_message',
                'footer_message',
            ]);
        });
    }
};
