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
        Schema::table('tables', function (Blueprint $table) {
            // Add primary key and indexes to the admins table
            Schema::table('delivery_men', function (Blueprint $table) {
                $table->unique('phone', 'delivery_men_phone_unique');
            });

            Schema::table('translations', function (Blueprint $table) {
                $table->unique('translationable_id', 'translations_translationable_id_index');
                $table->unique('locale', 'translations_locale_index');
            });



        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
