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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_internal_pages(): void
    {
        $this->get('/dashboard')
            ->assertRedirect(url('/login'));

        $this->get(route('funcionario.index'))
            ->assertRedirect(url('/login'));

        $this->get(route('tabela'))
            ->assertRedirect(url('/login'));

        $this->post(route('funcionario.cadastrar'))
            ->assertRedirect(url('/login'));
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

    public function test_common_user_cannot_open_user_management_table(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('tabela'))
            ->assertRedirect(route('minha.area'));
    }

    public function test_admin_can_open_user_management_table_with_employee_data(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário da tabela',
            'email' => 'funcionario-tabela@example.com',
            'senha' => Hash::make('senha-segura'),
            'cargo' => 'Técnico',
        ]);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('tabela'))
            ->assertOk()
            ->assertViewIs('tabela')
            ->assertViewHas('dados', fn ($dados): bool => $dados->contains(
                fn ($dado): bool => $dado->id === $funcionario->id
                    && $dado->nome === 'Funcionário da tabela'
                    && $dado->email === 'funcionario-tabela@example.com'
                    && $dado->cargo === 'Técnico'
            ))
            ->assertSee('Funcionário da tabela')
            ->assertSee('funcionario-tabela@example.com')
            ->assertSee('Técnico');
    }

    public function test_expired_token_is_rejected_and_cleared(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario, now()->subMinute());

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token->token)
            ->get('/dashboard')
        ->assertRedirect(url('/login'))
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
        ->assertRedirect(url('/login'));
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
            ->assertRedirect(url('/login'))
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

    public function test_admin_can_upload_employee_image_and_receive_json_response(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');

        $response = $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->post(route('funcionario.cadastrar'), [
                'nome' => 'Funcionário com foto',
                'email' => 'funcionario-foto@example.com',
                'cargo' => 'Técnico',
                'senha' => 'senha-segura',
                'confirmar_senha' => 'senha-segura',
                'imagem' => UploadedFile::fake()->image('funcionario.jpg'),
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Funcionário cadastrado com sucesso!');

        $funcionario = Funcionario::where('email', 'funcionario-foto@example.com')->firstOrFail();
        $this->assertNotEmpty($funcionario->imagem);
        Storage::disk('public')->assertExists($funcionario->imagem);
    }

    public function test_admin_cannot_upload_a_non_image_as_employee_image(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');

        $response = $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->postJson(route('funcionario.cadastrar'), [
                'nome' => 'Funcionário com arquivo inválido',
                'email' => 'funcionario-invalido@example.com',
                'cargo' => 'Técnico',
                'senha' => 'senha-segura',
                'confirmar_senha' => 'senha-segura',
                'imagem' => UploadedFile::fake()->createWithContent('arquivo.txt', 'texto sem imagem'),
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['imagem'])
            ->assertJsonPath('errors.imagem.0', 'Selecione um arquivo de imagem válido.');

        $this->assertDatabaseMissing('funcionarios', [
            'email' => 'funcionario-invalido@example.com',
        ]);
        Storage::disk('public')->assertEmpty();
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

    public function test_admin_can_view_employees_with_public_photo_urls(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');
        Storage::disk('public')->put('funcionarios/foto.jpg', 'conteudo da imagem');

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário listado',
            'email' => 'funcionario-listado@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
            'imagem' => 'funcionarios/foto.jpg',
        ]);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('tabela'))
            ->assertOk()
            ->assertViewIs('tabela')
            ->assertViewHas('dados', fn ($dados): bool => $dados->contains(
                fn ($dado): bool => $dado->id === $funcionario->id
                    && $dado->nome === 'Funcionário listado'
                    && $dado->email === 'funcionario-listado@example.com'
                    && $dado->cargo === 'Técnico'
            ))
            ->assertSee('/storage/funcionarios/foto.jpg', false)
            ->assertSee('Editar');
    }

    public function test_admin_sees_message_when_no_employees_are_registered(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('tabela'))
            ->assertOk()
            ->assertSee('Não há funcionários cadastrados.');
    }

    public function test_admin_can_load_employee_data_for_editing(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário editável',
            'email' => 'funcionario-editavel@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->getJson(route('funcionario.show', $funcionario))
            ->assertOk()
            ->assertJsonPath('id', $funcionario->id)
            ->assertJsonPath('nome', 'Funcionário editável')
            ->assertJsonPath('email', 'funcionario-editavel@example.com')
            ->assertJsonPath('cargo', 'Técnico')
            ->assertJsonPath('imagem_url', null);
    }

    public function test_admin_can_open_the_dedicated_employee_edit_page(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário para editar',
            'email' => 'funcionario-para-editar@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
        ]);

        $this->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('funcionario.editar', $funcionario))
            ->assertOk()
            ->assertViewIs('editar_funcionario')
            ->assertSee('value="Funcionário para editar"', false)
            ->assertSee('value="funcionario-para-editar@example.com"', false)
            ->assertSee('value="Técnico"', false)
            ->assertDontSee('name="senha"', false);
    }

    public function test_admin_can_update_employee_without_replacing_the_current_photo(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');
        Storage::disk('public')->put('funcionarios/foto-atual.jpg', 'conteudo da imagem');

        $funcionario = Funcionario::create([
            'nome' => 'Nome antigo',
            'email' => 'funcionario-editar@example.com',
            'cargo' => 'Cargo antigo',
            'senha' => Hash::make('senha-segura'),
            'imagem' => 'funcionarios/foto-atual.jpg',
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->putJson(route('funcionario.atualizar', $funcionario), [
                'nome' => 'Nome atualizado',
                'email' => 'funcionario-editar@example.com',
                'cargo' => 'Cargo atualizado',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('funcionario.nome', 'Nome atualizado')
            ->assertJsonPath('funcionario.cargo', 'Cargo atualizado')
            ->assertJsonPath('funcionario.imagem', 'funcionarios/foto-atual.jpg');

        $this->assertDatabaseHas('funcionarios', [
            'id' => $funcionario->id,
            'nome' => 'Nome atualizado',
            'cargo' => 'Cargo atualizado',
            'imagem' => 'funcionarios/foto-atual.jpg',
        ]);
        Storage::disk('public')->assertExists('funcionarios/foto-atual.jpg');
    }

    public function test_admin_can_replace_employee_photo_and_delete_the_previous_file(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');
        Storage::disk('public')->put('funcionarios/foto-atual.jpg', 'imagem antiga');

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário com foto anterior',
            'email' => 'funcionario-foto-anterior@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
            'imagem' => 'funcionarios/foto-atual.jpg',
        ]);

        $response = $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->putJson(route('funcionario.atualizar', $funcionario), [
                'nome' => $funcionario->nome,
                'email' => $funcionario->email,
                'cargo' => $funcionario->cargo,
                'imagem' => UploadedFile::fake()->image('foto-nova.jpg'),
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $funcionarioAtualizado = $funcionario->fresh();
        $this->assertNotSame('funcionarios/foto-atual.jpg', $funcionarioAtualizado->imagem);
        Storage::disk('public')->assertMissing('funcionarios/foto-atual.jpg');
        Storage::disk('public')->assertExists($funcionarioAtualizado->imagem);
    }

    public function test_admin_can_delete_employee_and_public_photo(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);
        Storage::fake('public');
        Storage::disk('public')->put('funcionarios/foto-para-excluir.jpg', 'conteudo da imagem');

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário para excluir',
            'email' => 'funcionario-para-excluir@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
            'imagem' => 'funcionarios/foto-para-excluir.jpg',
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->deleteJson('/api/deletar_funcionario', [
                'id_funcionario' => $funcionario->id,
                'usuario_id' => $usuario->id,
                'token' => $token->token,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('erro', 'n')
            ->assertJsonPath('mensagem', 'Funcionário excluído com sucesso!');

        $this->assertDatabaseMissing('funcionarios', [
            'id' => $funcionario->id,
        ]);
        Storage::disk('public')->assertMissing('funcionarios/foto-para-excluir.jpg');
    }

    public function test_delete_returns_404_when_employee_is_missing(): void
    {
        $usuario = $this->createUsuario();
        Admin::create(['usuario_id' => $usuario->id]);
        $token = $this->createToken($usuario);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->deleteJson('/api/deletar_funcionario', [
                'id_funcionario' => 99999,
                'usuario_id' => $usuario->id,
                'token' => $token->token,
            ])
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('erro', 's')
            ->assertJsonPath('mensagem', 'Funcionário não encontrado!');
    }

    public function test_common_user_cannot_list_or_update_employees(): void
    {
        $usuario = $this->createUsuario();
        $token = $this->createToken($usuario);

        $funcionario = Funcionario::create([
            'nome' => 'Funcionário protegido',
            'email' => 'funcionario-protegido@example.com',
            'cargo' => 'Técnico',
            'senha' => Hash::make('senha-segura'),
        ]);

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('tabela'))
            ->assertRedirect(route('minha.area'));

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->get(route('funcionario.editar', $funcionario))
            ->assertRedirect(route('minha.area'));

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->deleteJson('/api/deletar_funcionario', [
                'id_funcionario' => $funcionario->id,
                'usuario_id' => $usuario->id,
                'token' => $token->token,
            ])
            ->assertForbidden();

        $this->withCredentials()
            ->withUnencryptedCookie('usuario_id', (string) $usuario->id)
            ->withUnencryptedCookie('token', $token->token)
            ->putJson(route('funcionario.atualizar', $funcionario), [
                'nome' => 'Alteração não autorizada',
                'email' => $funcionario->email,
                'cargo' => $funcionario->cargo,
            ])
            ->assertRedirect(route('minha.area'));

        $this->assertDatabaseHas('funcionarios', [
            'id' => $funcionario->id,
            'nome' => 'Funcionário protegido',
        ]);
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
