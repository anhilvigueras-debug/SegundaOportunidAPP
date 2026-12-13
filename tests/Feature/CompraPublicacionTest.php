<?php

namespace Tests\Feature;

use App\Models\Publicacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompraPublicacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_muestra_una_vista_previa_sin_realizar_una_venta(): void
    {
        config(['transacciones.comision_puntos_base' => 500]);
        $vendedor = User::factory()->create(['telefono' => '5551234567']);
        $comprador = User::factory()->create();
        $publicacion = Publicacion::create([
            'titulo' => 'Mesa', 'descripcion' => 'Mesa usada', 'tipo' => 'Venta',
            'precio' => '100.10', 'categoria' => 'Hogar', 'estado_articulo' => 'Usado',
            'user_id' => $vendedor->id, 'disponible' => true,
        ]);

        $this->get(route('publicaciones.show', $publicacion))->assertDontSee('5551234567');
        $this->get(route('publicaciones.compra', $publicacion))->assertRedirect(route('login'));
        $this->actingAs($vendedor)->get(route('publicaciones.compra', $publicacion))->assertForbidden();
        $this->actingAs($comprador)->get(route('publicaciones.compra', $publicacion))
            ->assertOk()->assertSee('100.10')->assertSee('5.01')->assertSee('95.09')
            ->assertSee('no se realizará ningún cobro');
        $this->assertDatabaseCount('ventas', 0);

        $publicacion->update(['disponible' => false]);
        $this->get(route('publicaciones.compra', $publicacion))->assertNotFound();
    }
}
