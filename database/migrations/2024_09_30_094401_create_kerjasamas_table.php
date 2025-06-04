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
        Schema::create('tipe_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('status_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20);
        });

        Schema::create('lingkup_kerjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('lingkup_kerjas');
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('jenis_mitras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->boolean("status_aktif");
        });

        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('jenis_mitra_id')->constrained('jenis_mitras');
            $table->timestamps();
        });

        Schema::create('negaras', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->float('lat');
            $table->float('lon');
        });

        Schema::create('status_dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
        });

        Schema::create('kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('kerjasamas');
            $table->string('nomor_dokumen')->nullable();
            $table->string('judul_dokumen');
            $table->unsignedBigInteger('nilai_kontrak')->nullable();
            $table->foreignId('tipe_kerjasama_id')->constrained('tipe_kerjasamas');
            $table->foreignId('lingkup_kerja_id')->nullable()->constrained('lingkup_kerjas');
            $table->foreignId('status_kerjasama_id')->nullable()->constrained('status_kerjasamas');
            $table->foreignId('negara_id')->constrained('negaras');
            $table->foreignId("status_dokumen_id")->constrained("status_dokumens");
            $table->date('tgl_mulai')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create("kerjasama_files", function (Blueprint $table) {
            $table->id();
            $table->string("file_name");
            $table->string("hash_name");
            $table->foreignId("kerjasama_id")->constrained("kerjasamas");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipe_kerjasamas');
        Schema::dropIfExists('status_kerjasamas');
        Schema::dropIfExists('lingkup_kerjas');
        Schema::dropIfExists('mitras');
        Schema::dropIfExists('jenis_mitras');
        Schema::dropIfExists('negaras');
        Schema::dropIfExists("status_dokumens");
        Schema::dropIfExists('kerjasamas');
        Schema::dropIfExists("kerjasama_files");
    }
};
