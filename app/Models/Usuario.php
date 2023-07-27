<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;
    protected $table= 'usuario';
    protected $primarykey= 'id';
    public $timestamps= false;
    protected $fillable= [
        'id',
        'Nombre',
        'Apellido',
        'Tipo_identificacion',
        'Numero_identificacion',
        'Cargo',
        'Direccion',
        'Email',
        'Telefono',
    ];
}
