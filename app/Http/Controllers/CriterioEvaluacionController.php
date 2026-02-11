<?php

namespace App\Http\Controllers;

use App\Models\CriterioEvaluacion;
use Illuminate\Http\Request;

class CriterioEvaluacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $criterios = CriterioEvaluacion::all();
        return view('criterios.index', compact('criterios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('criterios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:100',
            'descripcion'=> 'nullable|string',
        ]);

        CriterioEvaluacion::create($validated);

        return redirect()->route('criterios.index')
            ->with('success', 'Criterio de Evaluacion creado exitosamente. ');
    }

    /**
     * Display the specified resource.
     */
    public function show(CriterioEvaluacion $criterios)
    {
        //
        return view('criterios.show', compact('criterios'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CriterioEvaluacion $criterios)
    {
    
        return view('criterios.edit', compact('criterios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CriterioEvaluacion $criterios)
    {
        //
        $validated = $request->validate([
            'nombre'=> 'required|string|max:255',
            'tipo'=> 'required|string|max:100',
            'descripcion'=> 'nullable|string',
        ]);

        $criterios->update($validated);

        return redirect()->route('criterios.index', compact('criterios'))
            ->with('success', 'Criterio de Evaluacion actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CriterioEvaluacion $criterios)
    {
        //
        $criterios->delete();

        return redirect()->route('criterios.index', compact('criterios'))
            ->with('success', 'El criterio se ha eliminado exitosamente.');

    }
}
