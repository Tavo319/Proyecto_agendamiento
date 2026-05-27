<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();

            $table->string(column: 'Nombre',length: 100);
            $table->string(column: 'Apellidos',length: 100);
            $table->string(column: 'CC',length: 100)->unique();
            $table->string(column: 'Nro_seguro',length: 100);
            $table->string(column: 'Fecha_Nacimiento',length: 100);
            $table->string(column: 'Genero',length: 10);
            $table->string(column: 'Celular',length: 20);
            $table->string(column: 'Correo',length: 100)->unique();
            $table->string(column: 'Direccion',length: 255);
            $table->string(column: 'Grupo_saguineo',length: 100);
            $table->string(column: 'Alergias',length: 255);
            $table->string(column: 'Contacto_emergencia_1',length: 100);
            $table->string(column: 'Contacto_emergencia_2',length: 100);
            $table->string(column: 'Observaciones',length: 255);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
