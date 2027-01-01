<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organization_settings')->cascadeOnDelete();
            // 0 = chat grup; selain itu id anggota pemilik chat pribadi.
            $table->unsignedBigInteger('thread')->default(0);
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->boolean('is_developer')->default(false);
            $table->string('type', 10)->default('text');
            $table->string('body', 1000);
            $table->foreignId('dues_bill_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('pinned')->default(false);
            $table->timestamp('created_at');
            $table->index(['organization_id', 'thread', 'id']);
        });
        Schema::create('chat_reads', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('thread');
            $table->unsignedBigInteger('last_id');
            $table->primary(['user_id', 'thread']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_reads');
        Schema::dropIfExists('chat_messages');
    }
};
