<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use App\Models\Pedido;
use App\Models\Usuario;
use App\Models\UsuarioToken;
use DateTimeInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_internal_pages(): void
    {
        $this->get('/dashboard')
            ->assertRedirect(route('login'));

        $this->get(route('funcionario.index'))
            ->assertRedirect(route('login'));

        $this->post(route('funcionario.cadastrar'))
            ->assertRedirect(route('login'));
    }

    public function test_common_user_sees_user_dashboard_and_cannot_open_admin_panel(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Consultar materiais')
            ->assertDontSee('Cadastrar Funcionário')
            ->assertDontSee('Gerenciar materiais');

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get('/paineladmin')
            ->assertRedirect(route('dashboard'));

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('funcionario.index'))
            ->assertRedirect(route('dashboard'));

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->post(route('funcionario.cadastrar'), [
                'nome' => 'Funcionário não autorizado',
                'email' => 'nao-autorizado@example.com',
                'cargo' => 'Técnico',
                'senha' => 'senha-segura',
                'confirmar_senha' => 'senha-segura',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('funcionarios', [
            'email' => 'nao-autorizado@example.com',
        ]);
    }

    public function test_admin_sees_admin_dashboard_and_can_open_admin_panel(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(route('funcionario.index'));

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get('/paineladmin')
            ->assertOk();

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('funcionario.index'))
            ->assertOk()
            ->assertSee('name="cargo"', false);
    }

    public function test_expired_token_is_rejected_and_cleared(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario, now()->subMinute());

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token->token)
            ->get('/dashboard')
            ->assertRedirect(route('login'))
            ->assertCookieExpired('usuario_id')
            ->assertCookieExpired('token');
    }

    public function test_inactive_user_is_redirected_to_login(): void
    {
        $usuario = $this->createUsuario();
        $usuario->update(['ativo' => false]);
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get('/dashboard')
            ->assertRedirect(route('login'));
    }

    public function test_unauthenticated_api_request_is_rejected(): void
    {
        $this->getJson('/api/listar_materiais')
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_consult_materials_api(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson('/api/listar_materiais')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_common_user_cannot_open_administrative_api(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson('/api/listar_usuarios')
            ->assertForbidden();
    }

    public function test_admin_can_open_administrative_api(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson('/api/listar_usuarios')
            ->assertOk()
            ->assertJsonPath('usuarios.0.id', $usuario->id);
    }

    public function test_common_user_only_sees_their_own_loans_and_orders(): void
    {
        $usuario = $this->createUsuario();
        $outroUsuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $emprestimoDoUsuario = Emprestimo::create([
            'id_usuario' => $usuario->id,
            'data_emprestimo' => now(),
            'status' => 'ativo',
        ]);
        Emprestimo::create([
            'id_usuario' => $outroUsuario->id,
            'data_emprestimo' => now(),
            'status' => 'ativo',
        ]);

        $pedidoDoUsuario = Pedido::create([
            'id_usuario' => $usuario->id,
            'data_pedido' => now(),
            'status' => 'pendente',
        ]);
        Pedido::create([
            'id_usuario' => $outroUsuario->id,
            'data_pedido' => now(),
            'status' => 'pendente',
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson('/api/listar_emprestimos')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $emprestimoDoUsuario->id);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson('/api/listar_pedidos')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $pedidoDoUsuario->id);
    }

    public function test_login_creates_token_and_sets_authentication_cookies(): void
    {
        $usuario = $this->createUsuario();

        $this->post(route('login.entrar'), [
            'email' => $usuario->email,
            'senha' => 'senha-segura',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertCookie('usuario_id', (string) $usuario->id, false)
            ->assertCookie('token', null, false);

        $this->assertDatabaseHas('usuario_token', [
            'usuario_id' => $usuario->id,
        ]);
    }

    public function test_invalid_credentials_do_not_create_a_token(): void
    {
        $usuario = $this->createUsuario();

        $this->post(route('login.entrar'), [
            'email' => $usuario->email,
            'senha' => 'senha-incorreta',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('usuario_token', [
            'usuario_id' => $usuario->id,
        ]);
    }

    public function test_logout_deletes_token_and_clears_authentication_cookies(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertCookieExpired('usuario_id')
            ->assertCookieExpired('token');

        $this->assertDatabaseMissing('usuario_token', ['id' => $token->id]);
    }

    public function test_admin_can_register_employee_with_hashed_password(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->post(route('funcionario.cadastrar'), [
                'nome' => 'Funcionário de teste',
                'email' => 'funcionario@example.com',
                'cargo' => 'Técnico de laboratório',
                'senha' => 'senha-segura',
                'confirmar_senha' => 'senha-segura',
            ])
            ->assertRedirect(route('funcionario.index'))
            ->assertSessionHas('success', 'Funcionário cadastrado com sucesso!');

        $this->assertDatabaseHas('funcionarios', [
            'nome' => 'Funcionário de teste',
            'email' => 'funcionario@example.com',
            'cargo' => 'Técnico de laboratório',
        ]);

        $funcionario = Funcionario::where('email', 'funcionario@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('senha-segura', $funcionario->senha));
    }

    public function test_employee_validation_rejects_duplicate_email_and_mismatched_password(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        Funcionario::create([
            'nome' => 'Funcionário existente',
            'email' => 'existente@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
        ]);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->post(route('funcionario.cadastrar'), [
                'nome' => 'Novo funcionário',
                'email' => 'existente@example.com',
                'cargo' => 'Assistente',
                'senha' => 'senha-segura',
                'confirmar_senha' => 'outra-senha',
            ])
            ->assertSessionHasErrors(['email', 'confirmar_senha'])
            ->assertSessionHasInput('nome', 'Novo funcionário');

        $this->assertDatabaseCount('funcionarios', 1);
    }

    private function createUsuario(): Usuario
    {
        return Usuario::create([
            'nome' => 'Usuário de teste',
            'email' => fake()->unique()->safeEmail(),
            'senha' => Hash::make('senha-segura'),
            'tipo' => 'usuario',
            'ativo' => true,
        ]);
    }

    private function createToken(Usuario $usuario, ?DateTimeInterface $validUntil = null): UsuarioToken
    {
        return UsuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => bin2hex(random_bytes(32)),
            'valido_ate' => $validUntil ?? now()->addDay(),
        ]);
    }
}
