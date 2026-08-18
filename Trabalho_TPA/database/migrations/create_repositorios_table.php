<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repositorios', function (Blueprint $table) {
            $table->id('id_repositorio');
            $table->unsignedBigInteger('id_projeto');
            $table->string('nome');
            $table->text('descricao');
            $table->string('tipo_repositorio');
            $table->date('data_criacao');
            $table->timestamps();

            $table->foreign('id_projeto')
                  ->references('id_projeto')
                  ->on('projetos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repositorios');
    }
};