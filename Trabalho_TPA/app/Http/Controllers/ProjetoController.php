<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        return response()->json(
            Projeto::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $projeto = Projeto::create($request->all());

        return response()->json(
            $projeto,
            201
        );
    }

    public function show(string $id)
    {
        $projeto = Projeto::find($id);

        if (!$projeto) {
            return response()->json(
                ['mensagem' => 'Projeto não encontrado'],
                404
            );
        }

        return response()->json(
            $projeto,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $projeto = Projeto::find($id);

        if (!$projeto) {
            return response()->json(
                ['mensagem' => 'Projeto não encontrado'],
                404
            );
        }

        $projeto->update($request->all());

        return response()->json(
            $projeto,
            200
        );
    }

    public function destroy(string $id)
    {
        $projeto = Projeto::find($id);

        if (!$projeto) {
            return response()->json(
                ['mensagem' => 'Projeto não encontrado'],
                404
            );
        }

        $projeto->delete();

        return response()->json(
            null,
            204
        );
    }
}