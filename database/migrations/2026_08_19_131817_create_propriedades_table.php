<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
class User extends Authenticatable
{
    public function store(Request $request)
    {
    $this->validate($request, [
        'usuario_id' => 'required|integer|exists:users,id',
        'nome' => 'required|string|max:100',
        'localizacao' => 'required|string|max:150',
        'hectares' => 'required|numeric|min:0',
        'tipo_solo' => 'nullable|string|max:100'
    ]);
    $dados = $request->validate([
        'usuario_id' => 'required|integer|exists:users,id',
        'nome' => 'required|string|max:100',
        'localizacao' => 'required|string|max:150',
        'hectares' => 'required|numeric|min:0',
        'tipo_solo' => 'nullable|string|max:100'
    ]);

    $propriedade = Propriedade::create($dados);

    return response()->json([
        'mensagem' => 'Propriedade criada com sucesso!',
        'dados_recebidos' => $dados,
        'propriedade' => $propriedade->toArray()
    ], 201);
    }
}