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
            $table->bigInteger('income_id');
            $table->string('number', 32);
            $table->date('date');
            $table->date('last_change_date');            
            $table->string('supplier_article', 32);            
            $table->string('tech_size', 32);
            $table->bigInteger('barcode');
            $table->unsignedMediumInteger('quantity');
            $table->string('total_price', 32);
            $table->date('date_close');
            $table->string('warehouse_name', 64);
            $table->bigInteger('nm_id');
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
