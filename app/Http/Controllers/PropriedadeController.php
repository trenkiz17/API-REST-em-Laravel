<?php

namespace App\Http\Controllers;

use App\Models\Propriedade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PropriedadeController extends Controller
{
    private function dados(Request $request): array
    {
        $required = $request->isMethod('post') ? 'required' : 'sometimes|required';

        return $request->validate([
            'usuario_id' => "$required|integer|exists:users,id",
            'nome' => "$required|string|max:100",
            'localizacao' => "$required|string|max:150",
            'hectares' => "$required|numeric|min:0|max:9999999999.99|decimal:0,2",
            'tipo_solo' => 'nullable|string|max:100',
        ]);
    }

    public function index(): JsonResponse
    {
        return response()->json(Propriedade::orderBy('nome')->orderBy('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(Propriedade::create($this->dados($request)), 201);
    }

    public function show(Propriedade $propriedade): JsonResponse
    {
        return response()->json($propriedade);
    }

    public function update(Request $request, Propriedade $propriedade): JsonResponse
    {
        $propriedade->update($this->dados($request));

        return response()->json($propriedade->refresh());
    }

    public function destroy(Propriedade $propriedade): Response
    {
        $propriedade->delete();

        return response()->noContent();
    }
}
