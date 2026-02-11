<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodoAcademico extends Model
{
    use HasFactory;

    protected $fillable = [
        'escuela_id',
        'numero_periodo',
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'activo'
    ];

    protected $cast = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];
    // * relacion: un periodo pertence a un escuela
    public function escuela(){
        return $this->belongsTo(Escuela::class);
    }

    // * relacion: un periodo tiene muchas calificaciones
    public function calificaciones(){
        return $this->hasMany(Calificacion::class);
    }

    //* relacion: en un periodo hay muchas asistencias 
    public function asistencias(){
        return $this->hasMany(Asistencias::class);
    }

    public function scopeActivo($query) {
        return $query->where('activo',true);
    }
    
    public function scopeOrdenados($query) {
        return $query->orderBy('numero_periodo');
    }
}
