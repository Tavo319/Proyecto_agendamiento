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
        Schema::create('secretarias', function (Blueprint $table) {
            $table->id();

            $table->string(column: 'Nombres',length: 100);
            $table->string(column: 'Apellidos',length: 100);
            $table->string(column: 'CC',length: 100);
            $table->string(column: 'Fecha_Nacimiento',length: 100);
            $table->string(column: 'Dirección',length: 255);
            $table->string(column: 'Celular',length: 100);

            $table->unsignedBigInteger(column: 'user_id');
            $table->foreign(columns: 'user_id')->references(columns: 'id')->on(table: 'users')->onDelete(action: 'cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secretarias');
    }
};
