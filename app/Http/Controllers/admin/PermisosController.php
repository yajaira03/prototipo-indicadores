<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Permisos;
use Illuminate\Http\Request;

class PermisosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $permiso = Permisos::all();
        return view('admin.permiso.index',compact('permiso'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.permiso.create');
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
            'description' => 'required|alpha|unique:permisos',
            
        ]);

       Permisos::create($request->all());
        

        return redirect()->route('admin.permiso.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Permisos  $permisos
     * @return \Illuminate\Http\Response
     */
    public function show(Permisos $permisos)
    {
        return view('admin.permiso.show', compact('permisos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Permisos  $permisos
     * @return \Illuminate\Http\Response
     */
    public function edit(Permisos $permiso)
    {
        return view('admin.permiso.edit',['permiso' =>
        $permiso]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Permisos  $permisos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $permisos = Permisos::find($id);
        $permisos->update($request->all());

        return redirect()->route('admin.permiso.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Permisos  $permisos
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $permisos = Permisos::find($id);
        $permisos->delete();

        return redirect()->route('admin.permiso.index');
    }
}
