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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->decimal('price', 8, 2)->default(0.00);
            $table->text('product_details')->nullable();
            $table->string('variation')->nullable();
            $table->decimal('discount_on_product', 8, 2)->nullable();
            $table->string('discount_type', 20)->default('amount');
            $table->integer('quantity')->default(1);
            $table->decimal('tax_amount', 8, 2)->default(1.00);
            $table->timestamps();
            $table->string('variant')->nullable();
            $table->string('unit', 255)->default('pc');
            $table->boolean('is_stock_decreased')->default(true);

            $table->index('product_id');
            $table->index('order_id');

            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            // You might need to adjust the above foreign key references
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_details');
    }
};
