<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    use HasFactory;

    protected $table= 'unidades';
    protected $primarykey= 'id';
    protected $fillable= [
        'id',
        'nombre',
        'descripcion',
        'parent_id'
    ];

    public function parent()
    {
        return $this->belongsTo(Unidad::class, 'parent_id');
    }
}
