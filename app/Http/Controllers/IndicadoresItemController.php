<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use App\Models\IndicadorItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class IndicadoresItemController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('indicadores_index'), 403);
        $indicadores_items = IndicadorItem::orderBy('fecha', 'desc')->paginate(10);
        $indicadores = Indicador::all();
        return view('indicadores_items.index', [
            'indicadores_items' => $indicadores_items,
            'indicadores' => $indicadores,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('indicadores_items_destroy'), 403);
        $indicador = IndicadorItem::find($id);
        $indicador->delete();

        return redirect()->route('indicadores_items.index')->with('success', 'IndicadorItem eliminada exitosamente!!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit(IndicadorItem $indicador, $id)
    {   
        $indicador = IndicadorItem::find($id);
        abort_if(Gate::denies('indicadores_items_edit'), 403);
        return view('indicadores_items.edit', [
            'indicador_item' => $indicador,
            'indicadores' => Indicador::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     */
    public function update(Request $request, $id)
    {
        $indicador = IndicadorItem::find($id);
        $indicador->update($request->all());
        return redirect()->route('indicadores_items.index')->with('success', 'Indicador actualizado exitosamente!!');
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $request->validate([
            'indicador_id' => 'required',
            'fecha' => 'required',
            'valor' => 'required',
        ]);

        $indicador = IndicadorItem::create($request->all());
        return redirect()->route('indicadores_items.index')->with('success', 'IndicadorItem creada exitosamente!!');
    }
}
