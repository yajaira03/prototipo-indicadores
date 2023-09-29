<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndicadorItem extends Model
{
    use HasFactory;

    protected $table= 'indicador_items';
    protected $primarykey= 'id';
    protected $fillable= [
        'id',
        'nombre',
        'descripcion',
        'valor',
        'fecha',
        'indicador_id',
        'user_id'
    ];

    public function indicador()
    {
        return $this->belongsTo(Indicador::class, 'indicador_id');
    }
}
