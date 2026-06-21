<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->string('button_color')->nullable()->after('icon_or_image');
            $table->string('text_color')->nullable()->after('button_color');
            $table->string('text_style')->nullable()->after('text_color');
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropColumn(['button_color', 'text_color', 'text_style']);
        });
    }
};
