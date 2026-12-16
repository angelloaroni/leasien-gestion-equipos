<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        Equipo::query()->insertOrIgnore([
            [
                'codigo' => 'EQ001',
                'tipo' => 'Laptop',
                'cliente' => 'Cliente Demo Norte',
                'estado' => 'Entregado',
                'fecha_entrega' => '2026-11-03',
            ],
            [
                'codigo' => 'EQ002',
                'tipo' => 'Monitor',
                'cliente' => 'Cliente Demo Sur',
                'estado' => 'Entregado',
                'fecha_entrega' => '2026-11-05',
            ],
            [
                'codigo' => 'EQ003',
                'tipo' => 'Impresora',
                'cliente' => 'Cliente Demo Norte',
                'estado' => 'Devuelto',
                'fecha_entrega' => '2026-11-12',
            ],
            [
                'codigo' => 'EQ-A12',
                'tipo' => 'Laptop',
                'cliente' => 'Cliente Demo Centro',
                'estado' => 'Programado',
                'fecha_entrega' => '2026-12-21',
            ],
        ]);
    }
}
