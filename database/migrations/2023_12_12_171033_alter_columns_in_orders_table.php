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
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->decimal('cancellation_charge', 8, 2)->default(0.00);
            $table->foreign('coupon_id')->references('id')->on("coupons")->onDelete('cascade');
            $table->dropColumn("delivery_address");
            $table->dropColumn("coupon_discount_title");
            $table->dropColumn("extra_discount");
            $table->dropColumn("callback");
            $table->dropColumn("coupon_code");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
