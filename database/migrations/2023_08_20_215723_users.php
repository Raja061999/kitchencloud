<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('f_name', 100)->nullable();
            $table->string('l_name', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('image', 100)->nullable();
            $table->tinyInteger('is_phone_verified')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 100);
            $table->rememberToken();
            $table->timestamps();
            $table->string('email_verification_token')->nullable();
            $table->string('phone')->nullable();
            $table->string('cm_firebase_token')->nullable();
            $table->string('temporary_token')->nullable();
            $table->tinyInteger('login_hit_count')->default(0);
            $table->tinyInteger('is_temp_blocked')->default(0);
            $table->timestamp('temp_block_time')->nullable();
            $table->string('login_medium', 255)->default('general');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};

