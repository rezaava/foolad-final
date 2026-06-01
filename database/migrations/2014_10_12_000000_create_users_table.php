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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('family')->nullable();
            $table->string('code_id')->unique();
            $table->string('password')->nullable();
            $table->string('name_fa')->nullable();
            $table->date('birtday')->nullable();
            $table->string('gender')->nullable();
            $table->string('edu')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('city2')->nullable();
            $table->string('kedmat')->nullable();
            $table->string('code_post')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('sponsored_persons')->nullable();
            $table->string('religion')->nullable();
            $table->string('religion2')->nullable();
            $table->string('place_birth')->nullable();
            $table->string('aderess_birt_2')->nullable();
            $table->string('desc_status')->nullable();
            $table->string('admin_check')->nullable();
            $table->string('img_id')->nullable();
            $table->string('img_birth')->nullable();
            $table->string('img_kedmat')->nullable();
            $table->string('img_marital')->nullable();
            $table->string('img_child')->nullable();
            $table->string('img_pay')->nullable();
            $table->string('img_user')->nullable();
            $table->string('status');
            $table->string('phone')->unique();
            // $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
