<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Escuela;
use App\Models\EsquemaEvaluacion;
use App\Models\PeriodoAcademico;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $grupos = Grupo::with(['escuela', 'periodoAcademico'])->get();      
        return view('grupos.index', compact('grupos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // se necesita cargas la listas para los select en el formulario
        $escuelas = Escuela::all();
        $esquemas = EsquemaEvaluacion::all();
        $periodos = PeriodoAcademico::all();

        return view('grupos.create', compact('escuelas', 'esquemas', 'periodos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'asignatura' => 'required|string',
            'ciclo_escolar' => 'required|string',
            'escuela_id' => 'required|exists:escuelas_id',
            'esquema_evaluacion_id' => 'required|exists:esquemas_evaluacion,id',
            'periodo_academico_id' => 'required|exists:periodos_academicos,id',
        ]);

        Grupo::create($validated);
        
        return redirect()->route('grupos.index')
            ->with('success', 'Grupo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Grupo $grupo)
    {
        //
        return view('grupos.show', compact('grupo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Grupo $grupo)
    {
        // se necesitan las listas de los grupos que utiliza grupo
        $escuelas = Escuela::all();
        $esquemas = EsquemaEvaluacion::all();
        $periodos = PeriodoAcademico::all();

        return view('grupos.edit', compact('grupo', 'escuela', 'esquemas', 'periodos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grupo $grupo)
    {
        //
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'asignatura' => 'required|string',
            'ciclo_escolar' => 'required|string',
            'escuela_id' => 'required|exists:escuelas_id',
            'esquema_evaluacion_id' => 'required|exists:esquemas_evaluacion,id',
            'periodo_academico_id' => 'required|exists:periodos_academicos,id',
        ]);

        $grupo->updated($validated);

        return redirect() ->route('grupos.index')
            ->with('success', 'Grupos actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grupo $grupo)
    {
        //
        $grupo->delete();
        return redirect()->route('grupos.index')
            ->with('success', 'Grupo eliminado exitosamente.');
    }
}
