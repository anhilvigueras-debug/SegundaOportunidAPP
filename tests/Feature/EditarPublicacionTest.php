<?php

namespace Tests\Feature;

use App\Models\Publicacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditarPublicacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_solo_el_propietario_puede_ver_y_editar_su_publicacion(): void
    {
        $propietario = User::factory()->create();
        $otro = User::factory()->create();
        $publicacion = Publicacion::create([
            'titulo' => 'Mesa', 'descripcion' => 'Mesa usada', 'tipo' => 'Venta',
            'precio' => 100, 'categoria' => 'Hogar', 'estado_articulo' => 'Usado',
            'user_id' => $propietario->id,
        ]);
        $datos = [
            'titulo' => 'Mesa actualizada', 'descripcion' => 'En buen estado', 'tipo' => 'Venta',
            'precio' => 150, 'categoria' => 'Hogar', 'estado_articulo' => 'Usado',
        ];
        $edit = route('publicaciones.edit', $publicacion);
        $update = route('publicaciones.update', $publicacion);

        $this->get($edit)->assertRedirect(route('login'));
        $this->put($update, $datos)->assertRedirect(route('login'));
        $this->get(route('publicaciones.show', $publicacion))->assertDontSee($edit);
        $this->actingAs($otro)->get(route('publicaciones.show', $publicacion))->assertDontSee($edit);
        $this->get(route('publicaciones.index'))->assertDontSee($edit);
        $this->get($edit)->assertForbidden();
        $this->put($update, [])->assertForbidden();
        $this->put($update, $datos)->assertForbidden();
        $this->assertDatabaseHas('publicacions', ['id' => $publicacion->id, 'titulo' => 'Mesa']);

        $this->actingAs($propietario)->get(route('publicaciones.show', $publicacion))->assertSee($edit);
        $this->get(route('publicaciones.index'))->assertSee($edit);
        $this->get($edit)->assertOk();
        $this->put($update, $datos)->assertRedirect(route('publicaciones.index'));
        $this->assertDatabaseHas('publicacions', ['id' => $publicacion->id, 'titulo' => 'Mesa actualizada']);
    }
}
