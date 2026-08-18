<?php

namespace App\Http\Controllers;

use App\Models\Repositorio;
use Illuminate\Http\Request;

class RepositorioController extends Controller
{
    public function index()
    {
        return response()->json(
            Repositorio::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $repositorio = Repositorio::create(
            $request->all()
        );

        return response()->json(
            $repositorio,
            201
        );
    }

    public function show(string $id)
    {
        $repositorio = Repositorio::find($id);

        if (!$repositorio) {
            return response()->json(
                ['mensagem' => 'Repositório não encontrado'],
                404
            );
        }

        return response()->json(
            $repositorio,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $repositorio = Repositorio::find($id);

        if (!$repositorio) {
            return response()->json(
                ['mensagem' => 'Repositório não encontrado'],
                404
            );
        }

        $repositorio->update(
            $request->all()
        );

        return response()->json(
            $repositorio,
            200
        );
    }

    public function destroy(string $id)
    {
        $repositorio = Repositorio::find($id);

        if (!$repositorio) {
            return response()->json(
                ['mensagem' => 'Repositório não encontrado'],
                404
            );
        }

        $repositorio->delete();

        return response()->json(
            null,
            204
        );
    }
}