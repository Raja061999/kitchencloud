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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('image')->nullable();
            $table->double('price', 8, 2)->default(0);
            $table->text('variations')->nullable();
            $table->decimal('tax', 8, 2)->default(0.00);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->string('attributes')->nullable();
            $table->string('category_ids')->nullable();
            $table->text('choice_options')->nullable();
            $table->decimal('discount', 8, 2)->default(0.00);
            $table->string('discount_type', 20)->default('percent');
            $table->string('tax_type', 20)->default('percent');
            $table->string('unit', 255)->default('pc');
            $table->bigInteger('total_stock')->default(0);
            $table->integer('min_order_qty')->default(1);
            $table->integer('special_menu')->default(0);
            $table->integer('is_veg')->default(0);
            $table->string('ingredient')->nullable();
            $table->string('full_description')->nullable();
            $table->softDeletes();

            $table->string('currency')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
