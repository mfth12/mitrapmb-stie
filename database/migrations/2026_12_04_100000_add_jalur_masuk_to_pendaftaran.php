<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pendaftaran', 'jalur_masuk')) {
            Schema::table('pendaftaran', function (Blueprint $table) {
                $table->string('jalur_masuk', 20)->nullable()->after('kelas');
            });
        }

        DB::statement('ALTER TABLE pendaftaran MODIFY id_calon_mahasiswa VARCHAR(255) NULL');

        DB::table('pendaftaran')->where('id_calon_mahasiswa', '')->update([
            'id_calon_mahasiswa' => null,
        ]);
    }

    public function down(): void
    {
        DB::table('pendaftaran')->whereNull('id_calon_mahasiswa')->update([
            'id_calon_mahasiswa' => '',
        ]);

        DB::statement('ALTER TABLE pendaftaran MODIFY id_calon_mahasiswa VARCHAR(255) NOT NULL');

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn('jalur_masuk');
        });
    }
};
