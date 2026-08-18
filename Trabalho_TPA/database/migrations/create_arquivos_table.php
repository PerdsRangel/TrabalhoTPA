<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arquivos', function (Blueprint $table) {
            $table->id('id_arquivo');
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_repositorio');

            $table->string('titulo');
            $table->string('tipo_arquivo');
            $table->string('caminho_arquivo');
            $table->decimal('tamanho', 10, 2);

            $table->text('texto_extraido')->nullable();

            $table->date('data_upload');

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('usuarios')
                ->onDelete('cascade');

            $table->foreign('id_repositorio')
                ->references('id_repositorio')
                ->on('repositorios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arquivos');
    }
};