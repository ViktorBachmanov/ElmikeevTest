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
            $table->string('g_number', 32)->nullable();
            $table->dateTime('date')->nullable();
            $table->date('last_change_date')->nullable();
            $table->string('supplier_article', 32)->nullable();
            $table->string('tech_size', 32)->nullable();
            $table->bigInteger('barcode')->nullable();
            $table->string('total_price', 32)->nullable();
            $table->unsignedTinyInteger('discount_percent')->nullable();
            $table->string('warehouse_name', 64)->nullable();
            $table->string('oblast', 64)->nullable();
            $table->bigInteger('income_id')->nullable();
            $table->string('odid', 32)->nullable();
            $table->bigInteger('nm_id')->nullable();
            $table->string('subject', 32)->nullable();
            $table->string('category', 32)->nullable();
            $table->string('brand', 32)->nullable();
            $table->boolean('is_cancel')->nullable();
            $table->date('cancel_dt')->nullable();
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
