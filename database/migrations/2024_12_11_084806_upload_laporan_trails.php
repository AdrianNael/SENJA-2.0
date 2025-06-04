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
        Schema::create('upload_laporan_trails', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true);
            $table->foreignId('laporan_id')->constrained('laporans')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('fungsi_direktorat_id')->constrained('fungsi_direktorats')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
            $table->primary(['laporan_id','fungsi_direktorat_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upload_laporan_trails');
    }
};
