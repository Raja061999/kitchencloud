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
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['0', '1', '2', '3', '4'])->default('0')->comment('0 - Pending, 1 - Approved, 2 - Rejected, 3 - Cancelled, 4 - Closed');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['0', '1', '2', '3'])->default('0')->comment('0 - Pending, 1 - Approved, 2 - Rejected, 3 - Cancelled');
        });
    }
};
