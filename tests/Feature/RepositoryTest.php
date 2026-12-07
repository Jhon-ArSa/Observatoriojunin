<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_repository_filters_and_hides_private_or_inactive_sources(): void
    {
        $source = [
            'title' => 'Estudio del agua', 'type' => 'Libro', 'author' => 'Autor local',
            'topic' => 'Agua', 'territory' => 'Junín', 'url' => 'https://example.org/libro',
            'summary' => 'Investigación local', 'active' => true, 'public' => true,
            'created_at' => now(), 'updated_at' => now(),
        ];
        DB::table('sources')->insert($source);
        DB::table('sources')->insert(array_replace($source, ['title' => 'Fuente privada', 'public' => false]));
        DB::table('sources')->insert(array_replace($source, ['title' => 'Fuente inactiva', 'active' => false]));
        DB::table('sources')->insert(array_replace($source, ['title' => 'Archivo local', 'url' => null]));

        $this->get(route('repository', ['buscar' => 'agua', 'tipo' => 'Libro']))
            ->assertOk()->assertSee('Estudio del agua')
            ->assertDontSee('Fuente privada')->assertDontSee('Fuente inactiva')->assertDontSee('Archivo local');
    }
}
