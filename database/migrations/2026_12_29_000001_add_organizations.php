<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['users', 'members', 'dues_bills', 'transactions'];

    public function up(): void
    {
        Schema::table('organization_settings', function (Blueprint $table) {
            $table->string('join_code', 10)->nullable()->unique();
            $table->timestamp('expires_at')->nullable()->index();
        });

        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('organization_id')->nullable()->constrained('organization_settings')->cascadeOnDelete();
            });
        }

        // Nomor anggota cukup unik di dalam satu UKM.
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['member_number']);
            $table->unique(['organization_id', 'member_number']);
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropForeign(['organization_id']);
            $table->dropUnique(['organization_id', 'member_number']);
            $table->unique('member_number');
            $table->dropColumn('organization_id');
        });

        foreach (['users', 'dues_bills', 'transactions'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropConstrainedForeignId('organization_id'));
        }

        Schema::table('organization_settings', function (Blueprint $table) {
            $table->dropUnique(['join_code']);
            $table->dropColumn(['join_code', 'expires_at']);
        });
    }
};
