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
            $table->string('recipient_name')->nullable()->after('secondary_color');
            $table->string('sender_name')->nullable()->after('recipient_name');
            $table->date('special_date')->nullable()->after('sender_name');
            $table->text('personal_message')->nullable()->after('special_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('celebrations', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'sender_name', 'special_date', 'personal_message']);
        });
    }
};
