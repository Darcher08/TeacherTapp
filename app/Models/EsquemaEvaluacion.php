<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EsquemaEvaluacion extends Model
{
    /*
     Nombre de la tabla 
     Importante redefinir porque en 'spanish'
     no basta unicamente con agregar 's'. 
    */
     use HasFactory;
     
    protected $table = 'esquemas_evaluacion'; 
    protected $fillable = ['nombre', 'descripcion'];

    public function grupos(){
        return $this->hasMany(Grupo::class,'esquema_evaluacion_id');
    }

    public function esquemasCriterios() {
        return $this->hasMany(EsquemaCriterios::class, 'esquema_evaluacion_id');
    }
}
