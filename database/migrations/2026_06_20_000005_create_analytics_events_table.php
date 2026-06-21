<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->foreignId('link_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type');
            $table->string('ip', 45)->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('device')->nullable();
            $table->string('browser')->nullable();
            $table->text('referrer')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['page_id', 'event_type', 'created_at']);
            $table->index('link_id');
            $table->index(['page_id', 'country']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
    }
};
