<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use Carbon\Carbon;
use Illuminate\Http\Request;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request  $request)
    {

        $query = Indicador::query();
        $data = $request->all();

        if (!empty($data['unidad_id'])) {
            $query->where('unidad_id', $data['unidad_id']);
        }

        if (!empty($data['user_id'])) {
            $query->where('user_id', $data['user_id']);
        }

        if (!empty($data['period'])) {
            $startDate = date('d-m-Y');
            $endDate = date('d-m-Y');
            PeriodTools::applyPeriod($data['period'], $startDate, $endDate);
            // Has indicadorItems between $startDate and $endDate
            $query->whereHas('indicadorItems', function ($query) use ($startDate, $endDate) {
                $startDate = Carbon::createFromFormat('d-m-Y', $startDate)->format('Y-m-d');
                $endDate = Carbon::createFromFormat('d-m-Y', $endDate)->format('Y-m-d');
                $query->whereBetween('fecha', [$startDate, $endDate]);
            });
        }

        $indicadores = $query->get();
        return view('home', [
            'data' => $request->all(),
            'periods' => PeriodTools::getPeriodsDesc(),
            'indicadores' => $indicadores,
            'users' => \App\Models\User::all(),
            'unidades' => \App\Models\Unidad::all(),
        ]);
    }
}
