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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('otp', 6)->nullable();
            $table->enum('is_email_verified', ['0', '1'])->default('0')->comment('0 - Not Verified, 1 - Verified');
            $table->enum('is_phone_verified', ['0', '1'])->default('0')->comment('0 - Not Verified, 1 - Verified');
            $table->enum('status', ['0', '1'])->default('0')->comment('0 - New User, 1 - Login User');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
