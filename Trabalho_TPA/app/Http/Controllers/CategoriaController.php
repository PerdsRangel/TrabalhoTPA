<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return response()->json(
            Categoria::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $categoria = Categoria::create($request->all());

        return response()->json(
            $categoria,
            201
        );
    }

    public function show(string $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json(
                ['mensagem' => 'Categoria não encontrada'],
                404
            );
        }

        return response()->json(
            $categoria,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json(
                ['mensagem' => 'Categoria não encontrada'],
                404
            );
        }

        $categoria->update($request->all());

        return response()->json(
            $categoria,
            200
        );
    }

    public function destroy(string $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json(
                ['mensagem' => 'Categoria não encontrada'],
                404
            );
        }

        $categoria->delete();

        return response()->json(
            null,
            204
        );
    }
}