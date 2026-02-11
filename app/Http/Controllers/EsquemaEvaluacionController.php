<?php

namespace App\Http\Controllers;

use App\Models\EsquemaEvaluacion;
use Illuminate\Http\Request;

class EsquemaEvaluacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $esquema = EsquemaEvaluacion::all();
        return view('esquemas_evaluacion.index', compact($esquema));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('esquemas_evaluacion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        EsquemaEvaluacion::create($validated);

        return redirect()->route('esquemas_evaluacion.index')
            ->with('success', 'Esquema de Evaluacion creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EsquemaEvaluacion $esquemaEvaluacion)
    {
        //
        $esquemaEvaluacion->load('esquemasCriterios.criterio');

        return view('esquemas_evaluacion.show', [
            'esquema' => $esquemaEvaluacion
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EsquemaEvaluacion $esquemaEvaluacion)
    {
        //
        return view('esuqemas_evaluacion.edit', [
            'esquema' => $esquemaEvaluacion
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EsquemaEvaluacion $esquemaEvaluacion)
    {
        //
        $validated = $request->validate([
            'nombre' => 'required|string|max:255', 
            'descripcion' => 'nullable|string',
        ]);

        $esquemaEvaluacion->update($validated);

        return redirect()->route('esquemas_evaluacion.index')
            ->with('success', 'Esquema actualizado correctamente.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EsquemaEvaluacion $esquemaEvaluacion)
    {
        //
        $esquemaEvaluacion->delete();
        return redirect()->route('esquemas_evaluacion.index')
            ->with('success', 'Esquema eliminado correctamente.');

    }
}
