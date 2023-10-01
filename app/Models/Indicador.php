<?php

namespace App\Models;

use App\Http\Controllers\PeriodTools;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    use HasFactory;

    protected $table= 'indicadores';
    protected $primarykey= 'id';
    protected $fillable= [
        'id',
        'nombre',
        'descripcion',
        'contable',
        'unidad_id',
        'user_id'
    ];

    public function unity()
    {
        return $this->belongsTo(Unidad::class, 'unidad_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function indicadorItems()
    {
        return $this->hasMany(IndicadorItem::class, 'indicador_id');
    }

    public function indicadorItemsQuery()
    {
        $request = request()->all();
        $query = IndicadorItem::query();

        if (!empty($request['period'])) {
            $startDate = date('d-m-Y');
            $endDate = date('d-m-Y');
            PeriodTools::applyPeriod($request['period'], $startDate, $endDate);
            $startDate = Carbon::createFromFormat('d-m-Y', $startDate)->format('Y-m-d');
            $endDate = Carbon::createFromFormat('d-m-Y', $endDate)->format('Y-m-d');
            $query->whereBetween('fecha', [$startDate, $endDate]);
        }
        $query->where('indicador_id', $this->id);

        return $query;

    }

    public function getValuesAsString()
    {
        $records = $this->indicadorItemsQuery()->orderBy('fecha')->get();
        $values = [];
        foreach ($records as $record) {
            $values[] = $record->valor;
        }
        return implode(',', $values);
    }

    public function getDatesAsString()
    {
        $records = $this->indicadorItemsQuery()->orderBy('fecha')->get();
        $values = [];
        foreach ($records as $record) {
            $values[] = $record->fecha;
        }
        return implode(',', $values);
    }

    public function average()
    {
        $records = $this->indicadorItemsQuery()->orderBy('fecha')->get();
        $values = [];
        foreach ($records as $record) {
            $values[] = $record->valor;
        }
        $result = array_sum($values) / count($values);
        return number_format($result, 2, '.', '');
    }

    public function getItemsByFilter($period, $unidad_id, $user_id)
    {
        $items = $this->indicadorItems();
        if (!empty($period)) {
            $startDate = date('d-m-Y');
            $endDate = date('d-m-Y');
            PeriodTools::applyPeriod($period, $startDate, $endDate);
            // Has indicadorItems between $startDate and $endDate
            $items->whereBetween('fecha', [$startDate, $endDate]);
        }
        if (!empty($unidad_id)) {
            $items->where('unidad_id', $unidad_id);
        }
        if (!empty($user_id)) {
            $items->where('user_id', $user_id);
        }
        return $items->get();
    }

    public function sumatoryByDates($dates = false)
    {
        $sql = "SELECT SUM(valor) as sumatory, fecha FROM indicador_items WHERE indicador_id = {$this->id} GROUP BY fecha ORDER BY fecha ASC";
        $result = \DB::select($sql);
        $values = [];
        foreach ($result as $record) {
            $values[$record->fecha] = $record->sumatory;
        }

        if ($dates) {
            $items = array_values($values);
        } else {
            $items = array_keys($values);
        }

        return implode(',', $items);

    }
}
