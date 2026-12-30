<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PostgreSQL menyimpan enum sebagai check constraint yang harus dilepas.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE dues_types DROP CONSTRAINT IF EXISTS dues_types_frequency_check');
        } else {
            Schema::table('dues_types', fn (Blueprint $table) => $table->string('frequency', 10)->change());
        }

        Schema::table('dues_types', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->date('generated_until')->nullable();
        });
        Schema::table('dues_bills', fn (Blueprint $table) => $table->string('period', 10)->nullable());

        $once = DB::table('dues_types')->where('frequency', 'once')->pluck('id')->flip();
        foreach (DB::table('dues_bills')->orderBy('id')->get(['id', 'dues_type_id', 'month', 'year']) as $bill) {
            DB::table('dues_bills')->where('id', $bill->id)->update([
                'period' => isset($once[$bill->dues_type_id]) ? 'once' : sprintf('%04d-%02d', $bill->year, $bill->month),
            ]);
        }

        // Indeks baru dibuat sebelum indeks lama dilepas.
        Schema::table('dues_bills', fn (Blueprint $table) => $table->unique(['member_id', 'dues_type_id', 'period']));
        Schema::table('dues_bills', fn (Blueprint $table) => $table->dropUnique(['member_id', 'dues_type_id', 'month', 'year']));
    }

    public function down(): void
    {
        // Tidak dikembalikan: tagihan harian dan mingguan melanggar indeks lama.
    }
};
