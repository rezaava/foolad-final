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
        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->string('name_job')->nullable();
            $table->string('name_compony')->nullable();
            $table->string('responsibility')->nullable();
            $table->string('tasks')->nullable();
            $table->string('img')->nullable();
            $table->string('date_stsart')->nullable();
            $table->string('date_end')->nullable();
            $table->bigInteger('user_id');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_experiences');
    }
};
