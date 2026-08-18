<?php

namespace App\Http\Controllers;

use App\Models\Arquivo;
use Illuminate\Http\Request;

class ArquivoController extends Controller
{
    public function index()
    {
        return response()->json(
            Arquivo::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $arquivo = Arquivo::create(
            $request->all()
        );

        return response()->json(
            $arquivo,
            201
        );
    }

    public function show(string $id)
    {
        $arquivo = Arquivo::find($id);

        if (!$arquivo) {
            return response()->json(
                ['mensagem' => 'Arquivo não encontrado'],
                404
            );
        }

        return response()->json(
            $arquivo,
            200
        );
    }

    public function update(Request $request, string $id)
    {
        $arquivo = Arquivo::find($id);

        if (!$arquivo) {
            return response()->json(
                ['mensagem' => 'Arquivo não encontrado'],
                404
            );
        }

        $arquivo->update(
            $request->all()
        );

        return response()->json(
            $arquivo,
            200
        );
    }

    public function destroy(string $id)
    {
        $arquivo = Arquivo::find($id);

        if (!$arquivo) {
            return response()->json(
                ['mensagem' => 'Arquivo não encontrado'],
                404
            );
        }

        $arquivo->delete();

        return response()->json(
            null,
            204
        );
    }
}