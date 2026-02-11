<?php

namespace App\Http\Controllers;

use App\Models\PeriodoAcademico;
use App\Models\Escuela;
use Illuminate\Http\Request;

class PeriodoAcademicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $periodos = PeriodoAcademico::with('escuela')->ordenados()->get();
        return view('periodos.index', compact('periodos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('periodos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'escuela_id' => 'required|exist:escuelas_id,id',
            'numero_periodo' => 'required|integer|min:1',
            'nombre'=> 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'activo' => 'boolean',                                      
        ]);

        // si se marca como activo, desactivar los demas
        // activo refiriendose a True
        if($request->has('activo') && $request->activo) {
            // busca todos los periodos de la escuela con ese id
            PeriodoAcademico::where('escuela_id', $request->escuela_id)
            ->update(['activo' => false]);
        }
        PeriodoAcademico::create($validated);
        return redirect() -> route('periodos.index')
        ->with('success', 'Periodo Academico creado exitosamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(PeriodoAcademico $periodoAcademico)
    {
        //
        $periodo->load('escuela');
        return view('periodos.show', compact('periodo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PeriodoAcademico $periodoAcademico)
    {
        //
        $escuelas = Escuela::all();
        return view('periodos.edit', compact('periodo', 'escuelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeriodoAcademico $periodoAcademico)
    {
        $validated = $request->validate([
            'escuela_id' => 'required|exist:escuelas_id,id',
            'numero_periodo' => 'required|integer|min:1',
            'nombre'=> 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'activo' => 'boolean',                                      
        ]);

        // si se marca como activo, desactivar los demas
        // activo refiriendose a True
        if($request->has('activo') && $request->activo) {
            PeriodoAcademico::where('escuela_id', $request->escuela_id)
            ->where('id', '!=', $periodo->id)
            ->update(['activo' => false]);
        }

        $periodo->updated($validated);

        return redirect() -> route('periodos.index')
            ->with('success', 'Periodo Academico creado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeriodoAcademico $periodoAcademico)
    {
        //
        $periodo->delete();
        return redirect()->route('periodos.index')
            ->with('success', 'Periodo eliminado exitosamente');
    }

    public function activar(PeriodoAcademico $periodo){
        PeriodoAcademico::where('escuela_id', $periodo->escuela_id)
            ->updated(['activo'=>false]);

        $periodo->update(['activo'=>true]);

        return redirect()->back()
            ->with('success', 'Periodo activado exitosamente');
    }
}
