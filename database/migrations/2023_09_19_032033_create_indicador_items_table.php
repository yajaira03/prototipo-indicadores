<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndicadorItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('indicador_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('descripcion', 40)->nullable();
            $table->double('valor', 40);
            $table->date('fecha');
            $table->unsignedBigInteger('user_id')->default(1);
            $table->unsignedBigInteger('indicador_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('indicador_id')->references('id')->on('indicadores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('indicador_items');
    }
}
