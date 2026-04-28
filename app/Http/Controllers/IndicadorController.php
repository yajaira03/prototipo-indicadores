<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use App\Models\Unidad;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class IndicadorController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('indicadores_index'), 403);
        $indicadores = Indicador::paginate(10);
       // $indicadores = Indicador::with('user')->paginate(10);
        return view('indicadores.index', compact('indicadores'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit(Indicador $indicador, $id)
    {
        $indicador = Indicador::find($id);
        abort_if(Gate::denies('indicadores_edit'), 403);
        return view('indicadores.edit', [
            'indicador' => $indicador,
            'unidades' => Unidad::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     */
    public function update(Request $request, $id)
    {
        $indicador = Indicador::find($id);
        $indicador->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'contable' => $request->contable == 'on' ? 1 : 0,
            'unidad_id' => intval($request->unidad_id),
        ]);

        return redirect()->route('indicadores.index')->with('success', 'Indicador actualizado exitosamente!!');
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('indicadores_destroy'), 403);
        $indicador = Indicador::find($id);
        $indicador->delete();

        return redirect()->route('indicadores.index')->with('success', 'Indicador eliminada exitosamente!!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(Gate::denies('indicadores_create'), 403);
        return view('indicadores.create', [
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
            'unidad_id' => 'required',
        ]);
        $data = $request->all();
        // Si el campo "contable" no está presente en la request o está desmarcado, asigna false.
        $data['contable'] = $request->has('contable') ? true : false;
        $data['user_id'] = auth()->user()->id;

        $indicador = Indicador::create($data);
        return redirect()->route('indicadores.index')->with('success', 'Indicador creada exitosamente!!');
    }


    public function show($id)
    {
        abort_if(Gate::denies('indicadores_index'), 403);
        $indicador = Indicador::find($id);
        $indicadoresQuery = $indicador->indicadorItemsQuery();
        $request = request();
        //group by user_id
        $indicadores = [];
        $totalVal = 0;
        foreach ($indicadoresQuery->get() as $indicadorItem) {
            $indicadores[$indicadorItem->user_id]['dates'][] = $indicadorItem->fecha;
            $indicadores[$indicadorItem->user_id]['values'][] = $indicadorItem->valor;
            $totalVal += $indicadorItem->valor;
        }

        $users = User::all();
        foreach ($users as $user) {
            if (empty($indicadores[$user->id]['values'])) {
                unset($indicadores[$user->id]);
                continue;
            }
            $indicadores[$user->id]['user'] = $user;
            $indicadores[$user->id]['total'] = array_sum($indicadores[$user->id]['values']);
            $indicadores[$user->id]['average'] = array_sum($indicadores[$user->id]['values']) / count($indicadores[$user->id]['values']);
            $indicadores[$user->id]['dates'] = implode(', ', $indicadores[$user->id]['dates']);
            $indicadores[$user->id]['values'] = implode(', ', $indicadores[$user->id]['values']);

        }

        return view('indicadores.show', [
            'totalVal' => number_format($totalVal, 2),
            'promVal' => number_format($totalVal / count($indicadores), 2),
            'indicador' => $indicador,
            'indicadores' => $indicadores,
            'data' => $request->all(),
            'periods' => PeriodTools::getPeriodsDesc(),
            'users' => $users,
            'unidades' => Unidad::all(),
        ]);
    }
}
