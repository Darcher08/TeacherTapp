<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Escuela extends Model
{
    // factory para hacer pruebas con datos generados
    use HasFactory;

    //asignacion masiva
    // *
    protected $fillable = [
        'nombre',
        'direccion',
    ];
    /**
     * Una escuela tiene muchos periodos academicos
     */
    public function periodos(){
        return $this->hasMany(PeriodoAcademico::class);
    }
    /**
     * Una escuela tiene muchos grupos
     */
    public function grupos() { 
        return $this->hasMany(Grupo::class);
    }

    public function periodoActivo(){
        return $this->hasOne(PeriodoAcademico::class)->where('activo', true);
    }
}
