<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->timestamp('photo_updated_at')->nullable());
        // Disk server bersifat sementara, jadi foto disimpan di database.
        Schema::create('user_photos', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            $table->string('mime', 50);
            $table->longText('content');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_photos');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('photo_updated_at'));
    }
};
