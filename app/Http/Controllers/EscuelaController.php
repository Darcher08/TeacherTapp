<?php

namespace App\Http\Controllers;

use App\Models\Escuela;
use Illuminate\Http\Request;

class EscuelaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $escuelas = Escuela::all();
        return view('escuelas.index', compact('escuelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('escuelas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:500'
        ]);
        
        Escuela::create($validated);

        return redirect()->route('escuelas.index')
        ->with('success', 'Escuela creada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Escuela $escuela)
    {
        return view('escuelas.show', compact('escuela'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Escuela $escuela)
    {
        return view('escuelas.edit', compact('escuela'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Escuela $escuela)
    {
        //
        $validated = $request->validate([
            'nombre'=> 'required|string|max:255',
            'direccion'=>'required|string|max:500',
        ]);

        //$escuela es la referencia a la escuela que se esta editando
        $escuela->update($validated);

        return redirect()->route('escuelas.index')
        ->with('success', 'Escuela actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Escuela $escuela)
    {
        /**
         * A diferencia de Django, no es necesario pasar el ID que
         * viene en la url, ya que laravel detecta que es un tipo de borrado
         * especifico para un dato en la db.
         */
        $escuela->delete();
        return redirect()->route('escuelas.index')
        ->with('sucess', 'Escuela eliminada exitosamente');
    }
}
