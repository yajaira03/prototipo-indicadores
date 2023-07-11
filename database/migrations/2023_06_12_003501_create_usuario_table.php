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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('Id', true);
            $table->string('Nombre', 45)->nullable();
            $table->string('Apellido', 45)->nullable();
            $table->string('Numero_identificacion', 45)->nullable();
            $table->string('Tipo_identificacion', 45)->nullable();
            $table->string('Cargo', 45)->nullable();
            $table->string('Direccion', 45)->nullable();
            $table->string('Email', 45)->nullable();
            $table->char('Telefono', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('usuario');
    }
};
