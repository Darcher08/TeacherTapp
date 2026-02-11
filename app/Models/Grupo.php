<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupo extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'escuela_id',
        'esquema_evaluacion_id',
        'periodo_academico_id',
        'nombre',
        'ciclo_escolar',
        'asignatura',
    ];

    // * relacion: un grupo pertence a un escuela
    public function escuela(){
        return $this->belongsTo(Escuela::class);
    }

    public function esquemaEvaluacion() {
        return $this->belongsTo(EsquemaEvaluacion::class, 'esquema_evaluacion_id');
    }

    public function periodoAcademico() { 
        return $this->belongsTo(PeriodoAcademico::class, 'periodo_academico_id');
    }

    public function alumnos() {
        return $this->hasMany(Alumno::class);
    }




}
