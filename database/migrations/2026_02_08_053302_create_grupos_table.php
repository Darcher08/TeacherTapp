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
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('escuela_id')
            ->constrained('escuelas')
            ->onDelete('cascade');

            $table->foreignId('esquema_evaluacion_id')
            ->constrained('esquemas_evaluacion')
            ->onDelete('set null');

            $table->string('nombre');
            $table->string('ciclo_escolar');
            $table->string('asignatura');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
