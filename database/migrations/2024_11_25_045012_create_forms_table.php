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
        Schema::create('tipe_forms', function (Blueprint $table) {
            $table->id();
            $table->string("nama");
        });

        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->string("nama");
            $table->string("url");
            $table->foreignId("tipe_form_id")->constrained("tipe_forms");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipe_forms');
        Schema::dropIfExists('forms');
    }
};
