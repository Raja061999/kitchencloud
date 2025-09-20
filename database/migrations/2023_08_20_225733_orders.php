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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('order_amount', 8, 2)->default(0.00);
            $table->decimal('coupon_discount_amount', 8, 2)->default(0.00);
            $table->string('coupon_discount_title')->nullable();
            $table->string('payment_status')->default('unpaid');
            $table->string('order_status')->default('pending');
            $table->decimal('total_tax_amount', 8, 2)->default(0.00);
            $table->string('payment_method')->nullable();
            $table->string('transaction_reference')->nullable();
            $table->unsignedBigInteger('delivery_address_id')->nullable();
            $table->timestamps();
            $table->boolean('checked')->default(false);
            $table->unsignedBigInteger('delivery_man_id')->nullable();
            $table->decimal('delivery_charge', 8, 2)->default(0.00);
            $table->text('order_note')->nullable();
            $table->string('coupon_code')->nullable();
            $table->string('order_type')->default('delivery');
            $table->unsignedBigInteger('branch_id')->default(1);
            $table->string('callback')->nullable();
            $table->decimal('extra_discount', 8, 2)->default(0.00);
            $table->text('delivery_address')->nullable();

            $table->index('user_id');
            $table->index('delivery_address_id');
            $table->index('delivery_man_id');
            $table->index('branch_id');

            $table->foreign('user_id')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('delivery_address_id')->references('id')->on('customer_addresses')->onDelete('set null');
            $table->foreign('delivery_man_id')->references('id')->on('delivery_men')->onDelete('set null');
            // You might need to adjust the above foreign key references

            // If you have a table named 'branches', adjust the following foreign key reference
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
