<?php

namespace App\Http\Controllers;

use App\Models\Unidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UnidadController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('unidades_index'), 403);
        $unidades = Unidad::paginate(5);
        return view('unidades.index', compact('unidades'));
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit(Unidad $unidad, $id)
    {   
        $unidad = Unidad::find($id);
        abort_if(Gate::denies('unidades_edit'), 403);
        return view('unidades.edit', [
            'unidad' => $unidad,
            'unidades' => Unidad::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     */
    public function update(Request $request, $id)
    {
        $unidad = Unidad::find($id);
        $unidad->update($request->all());

        return redirect()->route('unidades.index')->with('success', 'Unidad actualizado exitosamente!!');
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('unidades_destroy'), 403);
        $unidad = Unidad::find($id);
        $unidad->delete();

        return redirect()->route('unidades.index')->with('success', 'Unidad eliminada exitosamente!!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(Gate::denies('unidades_create'), 403);
        return view('unidades.create', [
            'unidades' => Unidad::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:unidades,nombre',
            'descripcion'=> 'required',
            'parent_id' => '',
        ]);

        $unidades = Unidad::create($request-> all());
        return redirect()->route('unidades.index')->with('success', 'Unidad creada exitosamente!!');
    }
}
