<?php

namespace Tests\Feature;

use Database\Seeders\EquipoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EquipoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_todos_los_equipos(): void
    {
        $this->seed(EquipoSeeder::class);

        $response = $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonCount(4)
            ->assertJsonStructure([
                '*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'],
            ])
            ->assertJsonPath('0.fecha_entrega', '2026-11-03');

        $this->assertSame(['EQ001', 'EQ002', 'EQ003', 'EQ-A12'], array_column($response->json(), 'codigo'));
    }

    public function test_clasifica_codigos_encontrados_y_ausentes(): void
    {
        $this->seed(EquipoSeeder::class);

        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001', 'EQ002', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001', 'EQ002'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_busca_fragmentos_literales_sin_distinguir_mayusculas(): void
    {
        $this->seed(EquipoSeeder::class);

        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ', '%', 'q-a', '_', '001']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ', 'q-a', '001'],
                'no_encontrados' => ['%', '_'],
            ]);
    }

    #[DataProvider('entradasInvalidas')]
    public function test_rechaza_entradas_invalidas(array $entrada, string $campo): void
    {
        $this->postJson('/api/validar-equipos', $entrada)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($campo);
    }

    public static function entradasInvalidas(): array
    {
        return [
            'ausente' => [[], 'codigos'],
            'texto suelto' => [['codigos' => 'EQ001'], 'codigos'],
            'lista vacía' => [['codigos' => []], 'codigos'],
            'objeto' => [['codigos' => ['primero' => 'EQ001']], 'codigos'],
            'elemento numérico' => [['codigos' => ['EQ001', 2]], 'codigos.1'],
            'elemento vacío' => [['codigos' => ['  ']], 'codigos.0'],
        ];
    }

    public function test_devuelve_errores_json_sin_encabezado_accept(): void
    {
        $this->post('/api/validar-equipos', ['codigos' => 'EQ001'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('codigos');
    }
}
