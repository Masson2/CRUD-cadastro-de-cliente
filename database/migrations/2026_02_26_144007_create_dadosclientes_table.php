<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('dadosclientes', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->date('dataNascimento')->nullable();
        $table->string('cep')->nullable();
        $table->string('numCasa')->nullable();
        $table->string('rua')->nullable();
        $table->string('bairro')->nullable();
        $table->string('cidade')->nullable();
        $table->string('uf')->nullable();
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('dadosclientes');
    }
};
