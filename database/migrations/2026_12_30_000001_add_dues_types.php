<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organization_settings')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('description')->nullable();
            $table->unsignedBigInteger('amount');
            $table->enum('frequency', ['monthly', 'once']);
            $table->timestamps();
        });

        Schema::table('dues_bills', function (Blueprint $table) {
            $table->foreignId('dues_type_id')->nullable()->constrained()->cascadeOnDelete();
        });

        // Tagihan lama dipindahkan ke "Iuran Kas" agar data tidak hilang.
        foreach (DB::table('dues_bills')->distinct()->pluck('organization_id')->filter() as $organization) {
            $type = DB::table('dues_types')->insertGetId([
                'organization_id' => $organization, 'name' => 'Iuran Kas', 'frequency' => 'monthly',
                'amount' => DB::table('organization_settings')->where('id', $organization)->value('default_amount'),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('dues_bills')->where('organization_id', $organization)->update(['dues_type_id' => $type]);
        }

        // Indeks baru dibuat lebih dulu karena foreign key member_id membutuhkannya.
        Schema::table('dues_bills', fn (Blueprint $table) => $table->unique(['member_id', 'dues_type_id', 'month', 'year']));
        Schema::table('dues_bills', fn (Blueprint $table) => $table->dropUnique(['member_id', 'month', 'year']));
    }

    public function down(): void
    {
        Schema::table('dues_bills', fn (Blueprint $table) => $table->unique(['member_id', 'month', 'year']));
        Schema::table('dues_bills', function (Blueprint $table) {
            $table->dropUnique(['member_id', 'dues_type_id', 'month', 'year']);
            $table->dropConstrainedForeignId('dues_type_id');
        });
        Schema::dropIfExists('dues_types');
    }
};
