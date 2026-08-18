<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        return response()->json(
            Usuario::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $usuario = Usuario::create($request->all());

        return response()->json(
            $usuario,
            201
        );
    }

    public function show(string $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(
                ['mensagem' => 'Usuário não encontrado'],
                404
            );
        }

        return response()->json(
            $usuario,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(
                ['mensagem' => 'Usuário não encontrado'],
                404
            );
        }

        $usuario->update($request->all());

        return response()->json(
            $usuario,
            200
        );
    }

    public function destroy(string $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(
                ['mensagem' => 'Usuário não encontrado'],
                404
            );
        }

        $usuario->delete();

        return response()->json(
            null,
            204
        );
    }
}