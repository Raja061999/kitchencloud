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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('location');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->string('available');
            $table->string('seats');
            $table->date('booking_date');
            $table->time('booking_time');
            $table->string('special')->nullable();
            $table->string('name')->nullable();
            $table->string('email_or_phone');
            $table->boolean('is_verified')->default(false);
            $table->string('otp', 6)->nullable();
            $table->enum('status', ['0', '1', '2'])->default('0')->comment('0 - Pending, 1 - Approved, 2 - Rejected');
            $table->softDeletes();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
