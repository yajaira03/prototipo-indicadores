<?php

namespace App\Http\Controllers;
use App\Models\Modulos;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\ModulosEditRequest;

use Illuminate\Http\Request;

class ModulosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('modulos_index'), 403);
        $modulo = Modulos::paginate(5);
        return view('modulo.index',compact('modulo'));
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('modulos_create'), 403);
        return view('modulo.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|alpha|unique:modulos,nombre',
            'descripcion'=> 'required|unique:modulos,descripcion',
        ]);

        $modulos = Modulos::create($request-> all());
        return redirect()->route('modulo.index')->with('success', 'Módulo creado exitosamente!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Modulos $modulos)
    {
        return view('modulo.show', compact('modulos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Modulos $modulo)
    {
        abort_if(Gate::denies('modulos_edit'), 403);
        
        //dd($modulos);
        return view('modulo.edit',['modulo' =>
        $modulo]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
    
        $modulos = Modulos::find($id);
        $modulos->update($request->all());

        return redirect()->route('modulo.index')->with('success', 'Módulo actualizado exitosamente!!');
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('modulos_delete'), 403);
        $modulos = Modulos::find($id);
        $modulos->delete();

        return redirect()->route('modulo.index')->with('success', 'Módulo eliminado exitosamente!!');
        
    }
}
