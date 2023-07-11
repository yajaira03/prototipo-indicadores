<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Modulos;
use Illuminate\Http\Request;

class ModulosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $modulo = Modulos::all();
        return view('admin.modulo.index', compact('modulo'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.modulo.create');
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
            'Nombre' => 'required|alpha|unique:modulos',
            'Descripcion'=> 'required',
        ]);

        $modulos = Modulos::create($request-> all());
        

        return redirect()->route('admin.modulo.index')->with('info', 'El módulo se creó con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Modulos  $modulos
     * @return \Illuminate\Http\Response
     */
    public function show(Modulos $modulos)
    {
        return view('admin.modulo.show', compact('modulos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Modulos  $modulos
     * @return \Illuminate\Http\Response
     */
    public function edit(Modulos $modulos)
    {
        //dd($modulos);
        return view('admin.modulo.edit',['modulo' =>
        $modulos]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Modulos  $modulos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Modulos $modulos)
    {
        $request->validate([
            'Nombre' => "required|unique:modulos,Nombre,$modulo->id",
            'Descripcion'=> 'required',
        ]);
        $modulos->update($request->all());

        return redirect()->route('admin.modulo.edit', $modulo)->with('info', 'El módulo se actualizó con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Modulos  $modulos
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modulos $modulos)
    {
        
        $modulos->delete();
        
        return redirect()->route('admin.modulo.index');
    }
}
