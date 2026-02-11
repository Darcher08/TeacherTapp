<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterioEvaluacion extends Model
{
    //
    use HasFactory;
    protected $table = 'criterios_evaluacion';
    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion'
    ];

    /**
     * Un criterio pueda estar presente en muchos esquemas de evaluacion 
     * a traves de la tabla EsquemaCriterios que sirve como puente.
     */

    public function esquemasCriterios(){ 
        return $this->hasMany(esquemasCriterio::class, 'criterio_evaluacion_id');
    }
}
