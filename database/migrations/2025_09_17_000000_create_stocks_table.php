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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->date('last_change_date')->nullable();            
            $table->string('supplier_article', 32)->nullable();
            $table->string('tech_size', 32)->nullable();
            $table->bigInteger('barcode')->nullable();
            $table->unsignedMediumInteger('quantity')->nullable();
            $table->boolean('is_supply')->nullable();
            $table->boolean('is_realization')->nullable();
            $table->unsignedMediumInteger('quantity_full')->nullable();
            $table->string('warehouse_name', 64)->nullable();
            $table->boolean('in_way_to_client')->nullable();
            $table->boolean('in_way_from_client')->nullable();
            $table->bigInteger('nm_id')->nullable();
            $table->string('subject', 32)->nullable();
            $table->string('category', 32)->nullable();
            $table->string('brand', 32)->nullable();
            $table->bigInteger('sc_code')->nullable();
            $table->string('price', 32)->nullable();
            $table->string('discount', 32)->nullable();            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stocks');
    }
};
