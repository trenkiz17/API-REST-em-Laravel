<?php

namespace Tests\Feature;

use App\Models\Propriedade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropriedadeTest extends TestCase
{
    use RefreshDatabase;

    public function test_ciclo_completo(): void
    {
        $user = User::factory()->create();
        $dados = ['usuario_id' => $user->id, 'nome' => 'Ipê', 'localizacao' => 'MG', 'hectares' => 12.5];
        $url = '/api/propriedades';
        $id = $this->postJson($url, $dados)->assertCreated()->assertJsonPath('hectares', '12.50')->json('id');
        $this->assertTrue(Propriedade::findOrFail($id)->usuario->is($user));
        $this->getJson($url)->assertOk()->assertJsonCount(1);
        $this->getJson("$url/$id")->assertOk()->assertJsonPath('nome', 'Ipê');
        $this->patchJson("$url/$id", ['nome' => 'Serra'])->assertOk()->assertJsonPath('nome', 'Serra');
        $this->putJson("$url/$id", $dados)->assertOk()->assertJsonPath('nome', 'Ipê');
        $this->deleteJson("$url/$id")->assertNoContent();
        $this->getJson("$url/$id")->assertNotFound()->assertJsonPath('erro', 'Propriedade não encontrada.');
        $this->assertDatabaseCount('propriedades', 0);
    }

    public function test_campos_invalidos_nao_sao_gravados(): void
    {
        $this->postJson('/api/propriedades', ['usuario_id' => 999, 'hectares' => -1])
            ->assertUnprocessable()->assertJsonValidationErrors(['usuario_id', 'nome', 'localizacao', 'hectares']);
        $this->seed();
        $id = Propriedade::firstOrFail()->id;
        $this->patchJson("/api/propriedades/$id", ['hectares' => '0.123', 'nome' => ' '])
            ->assertUnprocessable()->assertJsonValidationErrors(['nome', 'hectares']);
    }

    public function test_painel_com_dados_de_exemplo(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('propriedades', 3);
        $this->get('/')->assertOk()->assertSee('Equipe de demonstração')->assertDontSee('demo@example.test');
    }
}
