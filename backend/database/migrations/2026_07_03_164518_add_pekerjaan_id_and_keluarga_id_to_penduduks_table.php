<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->dropColumn('pekerjaan');
            $table->foreignId('pekerjaan_id')->nullable()->after('agama')->constrained('pekerjaan')->nullOnDelete();
            $table->foreignId('keluarga_id')->nullable()->after('pekerjaan_id')->constrained('keluarga')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->dropForeign(['pekerjaan_id']);
            $table->dropForeign(['keluarga_id']);
            $table->dropColumn(['pekerjaan_id', 'keluarga_id']);
            $table->string('pekerjaan')->after('agama');
        });
    }
};
