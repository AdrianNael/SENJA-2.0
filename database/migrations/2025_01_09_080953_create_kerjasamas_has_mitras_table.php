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
        Schema::create('kerjasamas_has_mitras', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true);
            $table->foreignId('kerjasama_id')->constrained('kerjasamas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade')->onUpdate('cascade');
            
            // $table->timestamps();
            $table->primary(['kerjasama_id','mitra_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kerjasamas_has_mitras');
    }
};
