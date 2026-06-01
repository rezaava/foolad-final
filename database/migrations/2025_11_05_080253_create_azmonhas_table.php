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
        Schema::create('azmonhas', function (Blueprint $table) {
            $table->id();
            $table->string('onvan_azmon');
            $table->string('no_soal');
            $table->string('sath_soal');
            $table->string('sath_soal_2');
            $table->string('sath_soal_3');
            $table->string('sath_soal_4');
            $table->string('no_azmon');
            $table->string('tedad_soal');
            $table->string('description');
            $table->string('time_azmon');
            $table->string('clock');
            $table->string('minute');
            $table->string('day');
            $table->string('month');
            $table->string('year');
            $table->string('time_soal');
            $table->string('time_delay');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('azmonhas');
    }
};
