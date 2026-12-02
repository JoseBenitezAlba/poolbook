<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistroBonosTest extends TestCase
{
    use RefreshDatabase;

    private function datosRegistro(): array
    {
        return [
            'name' => 'Ana Nueva',
            'email' => 'ana@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ];
    }

    /** @test */
    public function un_usuario_nuevo_recibe_5_bonos_y_el_mensaje_de_bienvenida()
    {
        Role::firstOrCreate(['name' => 'Usuario', 'guard_name' => 'web']);

        $respuesta = $this->post('/register', $this->datosRegistro());

        $respuesta->assertRedirect('/dashboard');
        $respuesta->assertSessionHas('bienvenida');

        $usuario = User::where('email', 'ana@example.com')->firstOrFail();
        $bono = $usuario->bonos()->first();
        $this->assertNotNull($bono);
        $this->assertEquals(5, $bono->sesiones_adquiridas);
        $this->assertEquals(0, $bono->sesiones_gastadas);
        $this->assertNull($bono->fecha_caducidad);
    }

    /** @test */
    public function los_usuarios_que_ya_existen_no_reciben_bonos()
    {
        $existente = User::factory()->create();

        $this->assertCount(0, $existente->bonos);
    }
}
