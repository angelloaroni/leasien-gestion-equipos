<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'tipo',
        'cliente',
        'estado',
        'fecha_entrega',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date:Y-m-d',
        ];
    }
}
