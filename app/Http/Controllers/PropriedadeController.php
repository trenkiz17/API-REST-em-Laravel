<?php

namespace App\Http\Controllers;

use App\Models\Propriedade;
use Illuminate\Http\Request;

class PropriedadeController extends Controller
{
    public function index()
    {
        $propriedades = Propriedade::all();

        return response()->json(
        $propriedades,
        200
     );
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'usuario_id' => 'required|integer|exists:usuarios,id',
            'nome' => 'required|string|max:100',
            'localizacao' => 'required|string|max:150',
            'hectares' => 'required|numeric|min:0',
            'tipo_solo' => 'nullable|string|max:100'
        ]);

        $propriedade = Propriedade::create($dados);

        return response()->json(
            $propriedade,
            201
        );
    }

    public function show(string $id)
    {
        $propriedade = Propriedade::find($id);

        if (!$propriedade) {
            return response()->json([
                'erro' => 'Propriedade não encontrada.'
            ], 404);
        }

        return response()->json(
            $propriedade,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $propriedade = Propriedade::find($id);

        if (!$propriedade) {
            return response()->json([
                'erro' => 'Propriedade não encontrada.'
            ], 404);
        }

        $dados = $request->validate([
            'usuario_id' => 'sometimes|integer|exists:usuarios,id',
            'nome' => 'sometimes|string|max:100',
            'localizacao' => 'sometimes|string|max:150',
            'hectares' => 'sometimes|numeric|min:0',
            'tipo_solo' => 'nullable|string|max:100'
        ]);

        $propriedade->update($dados);

        return response()->json(
            $propriedade,
            200
        );
    }

    public function destroy(string $id)
    {
        $propriedade = Propriedade::find($id);

        if (!$propriedade) {
            return response()->json([
                'erro' => 'Propriedade não encontrada.'
            ], 404);
        }

        $propriedade->delete();

        return response()->json(null, 204);
    }
}