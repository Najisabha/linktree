<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('background_color')->default('#ffffff');
            $table->string('button_color')->default('#000000');
            $table->string('text_color')->default('#000000');
            $table->unsignedInteger('text_size')->default(16);
            $table->boolean('text_bold')->default(false);
            $table->string('text_style')->default('sans-serif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
