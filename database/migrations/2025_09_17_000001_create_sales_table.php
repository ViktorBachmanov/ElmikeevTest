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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('g_number', 32)->nullable();
            $table->date('date')->nullable();
            $table->date('last_change_date')->nullable();
            $table->string('supplier_article', 32)->nullable();
            $table->string('tech_size', 32)->nullable();
            $table->bigInteger('barcode')->nullable();
            $table->string('total_price', 32)->nullable();
            $table->string('discount_percent')->nullable();
            $table->boolean('is_supply')->nullable();
            $table->boolean('is_realization')->nullable();
            $table->string('promo_code_discount', 32)->nullable();
            $table->string('warehouse_name', 64)->nullable();
            $table->string('country_name', 64)->nullable();
            $table->string('oblast_okrug_name', 64)->nullable();
            $table->string('region_name', 64)->nullable();
            $table->bigInteger('income_id')->nullable();            
            $table->string('sale_id', 32)->nullable();
            $table->string('odid', 32)->nullable();
            $table->string('spp', 32)->nullable();
            $table->string('for_pay', 32)->nullable();
            $table->string('finished_price', 32)->nullable();
            $table->string('price_with_disc', 32)->nullable();
            $table->bigInteger('nm_id')->nullable();
            $table->string('subject', 32)->nullable();
            $table->string('category', 32)->nullable();
            $table->string('brand', 32)->nullable();
            $table->boolean('is_storno')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
    }
};
