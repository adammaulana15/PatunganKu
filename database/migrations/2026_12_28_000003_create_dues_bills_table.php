<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('amount');
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'pending', 'paid'])->default('unpaid');
            $table->string('payment_proof')->nullable();
            $table->unsignedBigInteger('transfer_amount')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->unique(['member_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dues_bills');
    }
};
