<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_settings', function (Blueprint $table) {
            $table->string('theme_color', 7)->nullable();
        });

        // Nama data contoh lama diganti; nama buatan pengguna tidak diubah.
        DB::table('organization_settings')->where('name', 'UKM Teknologi Informasi')->update(['name' => 'Komunitas Contoh']);
        DB::table('organization_settings')->where('account_holder', 'Bendahara UKM')->update(['account_holder' => 'Bendahara Komunitas']);
    }

    public function down(): void
    {
        Schema::table('organization_settings', fn (Blueprint $table) => $table->dropColumn('theme_color'));
    }
};
