<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_publish_edit_and_unpublish_news(): void
    {
        $admin = User::factory()->create();
        DB::table('staff_roles')->insert(['user_id' => $admin->id, 'role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Encuentro vecinal', 'summary' => 'Resumen', 'body' => 'Contenido de la noticia', 'published' => '0',
        ])->assertRedirect(route('admin.news'));

        $id = DB::table('news_posts')->value('id');
        $this->get(route('news.show', $id))->assertNotFound();
        $this->post(route('admin.news.update', $id), [
            'title' => 'Encuentro vecinal', 'summary' => 'Resumen', 'body' => 'Contenido de la noticia', 'published' => '1',
        ])->assertRedirect();
        $this->get(route('news'))->assertSee('Encuentro vecinal');
        $this->get(route('news.show', $id))->assertSee('Contenido de la noticia');
        $this->post(route('admin.news.update', $id), [
            'title' => 'Encuentro vecinal', 'summary' => 'Resumen', 'body' => 'Contenido de la noticia', 'published' => '0',
        ])->assertRedirect();
        $this->get(route('news.show', $id))->assertNotFound();
    }

    public function test_news_management_is_restricted_to_administrators(): void
    {
        $analyst = User::factory()->create();
        DB::table('staff_roles')->insert(['user_id' => $analyst->id, 'role' => 'analista']);
        $this->get(route('admin.news'))->assertRedirect(route('login'));
        $this->actingAs($analyst)->get(route('admin.news'))->assertForbidden();
        $this->post(route('admin.news.store'), ['title' => 'Test'])->assertForbidden();
    }
}
