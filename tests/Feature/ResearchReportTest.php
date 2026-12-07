<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ResearchReportTest extends TestCase
{
    use RefreshDatabase;

    private function submission(): array
    {
        return ['name' => 'Ana Pérez', 'institution' => 'Universidad', 'topic' => 'Agua', 'province' => 'Huancayo',
            'location' => 'El Tambo', 'question' => '¿Cómo mejorar el acceso?', 'objectives' => 'Analizar el acceso.', 'consent' => '1'];
    }

    public function test_researcher_receives_only_report_approved_by_admin(): void
    {
        config(['listening.endpoint' => 'https://ia.test/chat', 'listening.model' => 'modelo-prueba']);
        Http::fake(['ia.test/*' => Http::response(['choices' => [['message' => ['content' => 'Borrador para revisar']]]])]);
        $this->post(route('research.store'), $this->submission())->assertRedirect(route('research.report'))->assertSessionHasNoErrors();
        Http::assertSent(fn ($request) => ! str_contains($request->body(), 'Ana Pérez') && ! str_contains($request->body(), 'Universidad'));
        $record = DB::table('research_requests')->first();
        $this->assertSame('Pendiente de revisión', $record->status);
        $this->get(route('research.report'))->assertOk()->assertDontSee('Borrador para revisar');
        $this->get(route('research.pdf'))->assertRedirect(route('research.report'));

        $admin = User::factory()->create();
        DB::table('staff_roles')->insert(['user_id' => $admin->id, 'role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.research.show', $record->id))->assertSee('Borrador para revisar');
        $this->post(route('admin.research.approve', $record->id), ['body' => 'Informe revisado', 'revision' => $record->revision])->assertRedirect();
        $this->get(route('research.report'))->assertSee('Informe revisado');
        $pdf = $this->get(route('research.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
    }

    public function test_unconfigured_ai_and_access_controls(): void
    {
        config(['listening.endpoint' => null, 'listening.model' => null]);
        $this->post(route('research.store'), $this->submission())->assertRedirect();
        $this->assertDatabaseHas('research_requests', ['status' => 'IA no configurada']);
        $this->get(route('admin.research'))->assertRedirect(route('login'));
        $analyst = User::factory()->create();
        DB::table('staff_roles')->insert(['user_id' => $analyst->id, 'role' => 'analista']);
        $this->actingAs($analyst)->get(route('admin.research'))->assertForbidden();
        $this->post(route('research.store'), array_replace($this->submission(), ['province' => 'Pasco']))->assertSessionHasErrors('province');
    }
}
