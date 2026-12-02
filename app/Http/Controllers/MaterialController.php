<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Categoria;
use App\Models\Localizacao;
use App\Models\Material;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    // Verificar se é administrador
    private function isAdmin(Request $request): bool
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return false;
        }

        return Admin::where('usuario_id', $usuario->id)->exists();
    }

    // Verificar permissão administrativa
    private function verificarAdmin(Request $request): ?JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Você não tem permissão para acessar os materiais.',
            ], 403);
        }

        return null;
    }

    // Abrir página de materiais
    public function index(Request $request): View|RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('minha.area')
                ->with('error', 'Você não tem permissão para acessar os materiais.');
        }

        return view('materiais', [
            'usuario' => $request->attributes->get('usuario'),
            'isAdmin' => true,
            'materiais' => Material::query()->with(['categoria', 'localizacao'])->get(),
            'categorias' => Categoria::query()->orderBy('nome')->get(),
        ]);
    }

    // Abrir página de cadastro
    public function create(Request $request): View
    {
        return view('materiais_novo', [
            'usuario' => $request->attributes->get('usuario'),
            'categorias' => Categoria::query()->orderBy('nome')->get(),
            'localizacoes' => Localizacao::query()->orderBy('nome')->get(),
        ]);
    }

    // Abrir página de edição
    public function edit(Request $request, Material $material): View
    {
        return view('editar_material', [
            'usuario' => $request->attributes->get('usuario'),
            'material' => $material,
            'categorias' => Categoria::query()->orderBy('nome')->get(),
            'localizacoes' => Localizacao::query()->orderBy('nome')->get(),
        ]);
    }

    // Cadastrar material pela web
    public function storeWeb(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:255', 'unique:materiais,codigo'],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'id_categoria' => ['required', 'integer', 'exists:categorias,id'],
            'id_localizacao' => ['required', 'integer', 'exists:localizacoes,id'],
            'quantidade' => ['required', 'integer', 'min:0'],
            'quantidade_disponivel' => ['required', 'integer', 'min:0', 'lte:quantidade'],
            'quantidade_minima' => ['required', 'integer', 'min:0'],
            'estado' => ['required', 'string', 'max:255'],
            'tipo_material' => ['required', 'string', 'max:255'],
            'imagem' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:102400'],
        ]);

        $dados['imagem'] = $request->file('imagem')->store('materiais', 'public');

        Material::create($dados);

        return redirect()->route('materiais')->with('success', 'Material cadastrado com sucesso.');
    }

    // Listar todos os materiais
    public function listar(Request $request): JsonResponse
    {
        if ($erro = $this->verificarAdmin($request)) {
            return $erro;
        }

        return response()->json(Material::all());
    }

    // Consultar material por ID
    public function show(Request $request, $id): JsonResponse
    {
        if ($erro = $this->verificarAdmin($request)) {
            return $erro;
        }

        $material = Material::find($id);

        if (! $material) {
            return response()->json([
                'mensagem' => 'Material não encontrado.',
            ], 404);
        }

        return response()->json($material);
    }

    // Cadastrar material
    public function store(Request $request): JsonResponse
    {
        if ($erro = $this->verificarAdmin($request)) {
            return $erro;
        }

        $dados = $request->validate([
            'codigo' => 'required|string|max:255|unique:materiais,codigo',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'id_categoria' => 'required|integer|exists:categorias,id',
            'id_localizacao' => 'required|integer|exists:localizacoes,id',
            'quantidade' => 'required|integer|min:0',
            'quantidade_disponivel' => 'required|integer|min:0|lte:quantidade',
            'quantidade_minima' => 'required|integer|min:0',
            'estado' => 'required|string|max:255',
            'tipo_material' => 'required|string|max:255',
            'imagem' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:102400'],
        ]);

        $dados['imagem'] = $request->file('imagem')->store('materiais', 'public');

        $material = Material::create($dados);

        return response()->json([
            'erro' => 'n',
            'mensagem' => 'Material cadastrado com sucesso!',
            'material' => $material,
        ], 201);
    }

    // Editar material
    public function update(Request $request, int $id): JsonResponse
    {
        if ($erro = $this->verificarAdmin($request)) {
            return $erro;
        }

        $material = Material::find($id);

        if (! $material) {
            return response()->json([
                'mensagem' => 'Material não encontrado.',
            ], 404);
        }

        $dados = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materiais', 'codigo')->ignore($material)
            ],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'id_categoria' => ['required', 'integer', 'exists:categorias,id'],
            'id_localizacao' => ['required', 'integer', 'exists:localizacoes,id'],
            'quantidade' => ['required', 'integer', 'min:0'],
            'quantidade_disponivel' => ['required', 'integer', 'min:0', 'lte:quantidade'],
            'quantidade_minima' => ['required', 'integer', 'min:0'],
            'estado' => ['required', 'string', 'max:255'],
            'tipo_material' => ['required', 'string', 'max:255'],
            'imagem' => [
                $material->imagem ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:102400'
            ],
        ]);

        $imagemAntiga = $material->imagem;

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('materiais', 'public');
        }

        $material->update($dados);

        if ($request->hasFile('imagem') && $imagemAntiga) {
            Storage::disk('public')->delete($imagemAntiga);
        }

        return response()->json([
            'erro' => 'n',
            'mensagem' => 'Material atualizado com sucesso!',
            'material' => $material->fresh(),
        ]);
    }

    // Excluir material
    public function deleta_material(Request $request): JsonResponse
    {
        if ($erro = $this->verificarAdmin($request)) {
            return $erro;
        }

        $request->validate([
            'id_material' => 'required|integer'
        ]);

        $material = Material::find($request->id_material);

        if ($material) {

            if ($material->imagem != null) {
                Storage::disk('public')->delete($material->imagem);
            }

            $material->delete();

            return response()->json([
                'message' => 'Material deletado com sucesso',
                'erro' => 'n'
            ], 200);
        }

        return response()->json([
            'message' => 'Material não encontrado',
            'erro' => 's'
        ], 200);
    }
}
