<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndicadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('indicadores', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nombre', 150)->nullable();
            $table->string('descripcion', 150);
            $table->boolean('contable')->default(true);
            $table->unsignedBigInteger('unidad_id');
            $table->unsignedBigInteger('user_id');
            
            $table->foreign('unidad_id')->references('id')->on('unidades');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('indicadores');
    }
}
