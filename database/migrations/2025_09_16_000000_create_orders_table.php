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
            $table->string('g_number', 32);
            $table->dateTime('date');
            $table->date('last_change_date');
            $table->string('supplier_article', 32);
            $table->string('tech_size', 32);
            $table->bigInteger('barcode');
            $table->string('total_price', 32);
            $table->unsignedTinyInteger('discount_percent');
            $table->string('warehouse_name', 64);
            $table->string('oblast', 64);
            $table->bigInteger('income_id');
            $table->string('odid', 32);
            $table->bigInteger('nm_id');
            $table->string('subject', 32);
            $table->string('category', 32);
            $table->string('brand', 32);
            $table->boolean('is_cancel')->default(false);
            $table->date('cancel_dt')->nullable();
            $table->timestamps();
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
