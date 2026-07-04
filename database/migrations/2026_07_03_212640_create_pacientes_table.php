<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('telefone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable()->unique();
            $table->enum('sexo', ['M', 'F', 'Outro']);
            $table->date('data_nascimento');
            $table->text('endereco')->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('canal_preferido', ['whatsapp', 'email', 'telefone', 'nenhum'])->default('whatsapp');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};