<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EquipoController extends Controller
{
    public function index(): JsonResponse
    {
        //equivalente a un SELECT * FROM equipos ORDER BY id;
        return response()->json(Equipo::query()->orderBy('id')->get());
    }


    //para determinar cuales existen dentro de la base de datos
    public function validarCodigos(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'codigos' => ['required', 'array', 'list'],
            'codigos.*' => ['required', 'string'],
        ]);

        $codigosRegistrados = Equipo::query()->pluck('codigo')->map(Str::lower(...));

        [$encontrados, $noEncontrados] = collect($datos['codigos'])->partition(
            function (string $codigo) use ($codigosRegistrados): bool {
                $fragmento = Str::lower($codigo);

                return $codigosRegistrados->contains(
                    fn (string $registrado): bool => str_contains($registrado, $fragmento),
                );
            },
        );

        return response()->json([
            'encontrados' => $encontrados->values(),
            'no_encontrados' => $noEncontrados->values(),
        ]);
    }
}
