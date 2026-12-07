<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ListeningWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function answers(): array
    {
        $a = [];
        foreach (config('listening.steps') as $fields) {
            foreach ($fields as $key => [$label,$kind]) {
                $a[$key] = is_array($kind) ? $kind[0] : 'Escasez de agua para riego';
            }
        }

        return array_replace($a, ['afectados' => ['Productores'], 'provincia' => 'Huancayo', 'distrito' => 'Huancayo', 'res_provincia' => 'Huancayo', 'res_distrito' => 'Huancayo', 'email' => 'privado@example.org', 'whatsapp' => '987654321']);
    }

    public function test_review_and_delivery_with_private_contacts(): void
    {
        $this->get('/participar')->assertOk()->assertSee('La situación');
        $this->get('/equipo')->assertRedirect('/ingresar');
        $analyst = User::factory()->create();
        $reviewer = User::factory()->create();
        $admin = User::factory()->create();
        foreach ([[$analyst, 'analista'], [$reviewer, 'revisor'], [$admin, 'admin']] as [$user,$role]) {
            DB::table('staff_roles')->insert(['user_id' => $user->id, 'role' => $role]);
        }
        $this->actingAs($admin)->get('/equipo/administracion')->assertOk();
        $this->actingAs($analyst)->get('/equipo/fuentes')->assertOk();
        $this->post('/equipo/fuentes', ['title' => 'Agua para riego', 'summary' => 'El boletín describe la escasez de agua.', 'type' => 'Literatura gris', 'author' => 'Equipo local', 'topic' => 'Agua', 'territory' => 'Huancayo', 'url' => 'https://example.org/agua', 'active' => 1])->assertSessionHasNoErrors();
        config(['listening.endpoint' => 'https://ia.test/chat', 'listening.model' => 'prueba']);
        Http::fake(['ia.test/*' => Http::response(['choices' => [['message' => ['content' => 'El boletín describe escasez [F1].']]]])]);
        $this->post('/participar', $this->answers())->assertSessionHasNoErrors()->assertRedirect('/recibida');
        Http::assertSent(fn ($r) => ! str_contains($r->body(), 'privado@example.org') && ! str_contains($r->body(), '987654321') && str_contains($r->body(), 'bolet'));
        $case = DB::table('concerns')->first();
        $path = '/equipo/casos/'.$case->id;
        $this->assertSame('Informe generado', $case->status);
        $this->assertStringNotContainsString('privado', $case->answers);
        $this->get('/equipo')->assertOk()->assertSee($case->code);
        $this->get($path)->assertOk()->assertDontSee('privado@example.org');
        $this->get($path.'/pdf')->assertForbidden();
        $this->post($path, ['action' => 'edit', 'status' => 'Informe generado', 'version' => 1, 'body' => 'Texto revisado'])->assertSessionHasNoErrors();
        $this->post($path, ['action' => 'review', 'status' => 'Informe generado', 'version' => 2])->assertRedirect();
        $this->post($path, ['action' => 'approve', 'status' => 'En revisión', 'version' => 2])->assertForbidden();
        $this->actingAs($reviewer)->post($path, ['action' => 'approve', 'status' => 'En revisión', 'version' => 2])->assertRedirect();
        $pdf = $this->get($path.'/pdf')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->actingAs($analyst)->post($path, ['action' => 'deliver', 'status' => 'Aprobada', 'version' => 3, 'recipient' => 'Mesa vecinal', 'medium' => 'Presencial', 'delivered_at' => today()->toDateString()])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('concerns', ['id' => $case->id, 'status' => 'Entregada']);
        $this->actingAs($admin)->get($path)->assertOk()->assertSee('privado@example.org');
    }

    public function test_decline_and_invalid_district_do_not_store_a_case(): void
    {
        $this->post('/participar', ['autoriza' => 'No', 'email' => 'privado@example.org'])->assertRedirect('/');
        $this->assertDatabaseCount('contacts', 0);
        $this->assertDatabaseHas('consents', ['accepted' => false, 'concern_id' => null]);
        $this->post('/participar', array_replace($this->answers(), ['distrito' => 'Distrito inválido']))->assertSessionHasErrors('distrito');
        $this->assertDatabaseCount('concerns', 0);
    }

    public function test_local_draft_identifies_missing_evidence(): void
    {
        $this->post('/participar', $this->answers())->assertSessionHasNoErrors();
        $r = DB::table('reports')->first();
        $this->assertNotNull($r);
        $this->assertStringContainsString('No se encontró evidencia suficiente', $r->body);
        $this->assertSame('[]',$r->references);
    }
}
