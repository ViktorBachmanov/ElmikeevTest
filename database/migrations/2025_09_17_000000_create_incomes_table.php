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
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('income_id')->nullable();
            $table->string('number', 32)->nullable();
            $table->date('date')->nullable();
            $table->date('last_change_date')->nullable();            
            $table->string('supplier_article', 32)->nullable();            
            $table->string('tech_size', 32)->nullable();
            $table->bigInteger('barcode')->nullable();
            $table->unsignedMediumInteger('quantity')->nullable();
            $table->string('total_price', 32)->nullable();
            $table->date('date_close')->nullable();
            $table->string('warehouse_name', 64)->nullable();
            $table->bigInteger('nm_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('incomes');
    }
};
