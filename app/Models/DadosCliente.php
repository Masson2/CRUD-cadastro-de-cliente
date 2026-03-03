<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DadosCliente extends Model
{
    protected $table = 'dadosclientes';

    protected $fillable = [
        'nome',
        'dataNascimento',
        'cep',
        'numCasa',
        'rua',
        'bairro',
        'cidade',
        'uf'
    ];
}
