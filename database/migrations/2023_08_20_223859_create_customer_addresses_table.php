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
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->enum('address_type', ['Home', 'Work','Others'])->nullable();
            $table->string('contact_person_number', 20);
            $table->string('house_no', 50)->nullable();
            $table->string('landmark', 50)->nullable();
            $table->string('address', 250)->nullable();
            $table->string('latitude', 255)->nullable();
            $table->string('longitude', 255)->nullable();
            $table->timestamps();
            $table->bigInteger('user_id')->nullable();
            $table->string('contact_person_name', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_addresses');
    }
};
