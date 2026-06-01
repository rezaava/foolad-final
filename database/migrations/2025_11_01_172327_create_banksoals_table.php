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
        Schema::create('banksoals', function (Blueprint $table) {
            $table->id();
            $table->string('no_soal');
            $table->string('time_soal');
            $table->string('no_azmon');
            $table->string('sath_azmon');
            $table->string('onvan_soal');
            $table->string('javab_darest');
            $table->string('javab_ghalt_one');
            $table->string('javab_ghalt_two');
            $table->string('javab_ghalt_three');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banksoals');
    }
};
