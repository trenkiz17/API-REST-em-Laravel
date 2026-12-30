<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $usuario = User::firstOrCreate(
            ['email' => 'demo@example.test'],
            ['name' => 'Equipe de demonstração', 'password' => Str::random(48)]
        );

        foreach ([
            ['Sítio Ipê', 'Vespasiano, MG', 18.75, 'Argiloso'],
            ['Fazenda Horizonte', 'Lagoa Santa, MG', 145, 'Arenoso'],
            ['Chácara das Flores', 'Pedro Leopoldo, MG', 6.5, 'Argiloso'],
        ] as [$nome, $localizacao, $hectares, $tipo_solo]) {
            $usuario->propriedades()->firstOrCreate(
                compact('nome'), compact('localizacao', 'hectares', 'tipo_solo')
            );
        }
    }
}
