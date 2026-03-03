<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DadosCliente;
use Illuminate\Http\Request;



class DadosClienteController extends Controller
{
    public function index()
    {
        $clientes = DadosCliente::orderBy('id', 'desc')->get();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('dadoscliente.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'dataNascimento' => 'required|date|before_or_equal:today',
            'cep' => ['required', 'regex:/^\d{5}-?\d{3}$/'],
            'numCasa' => 'required|integer|min:1',
            'rua' => 'required',
            'bairro' => 'required',
            'cidade' => 'required',
            'uf' => 'required'
        ]);

        DadosCliente::create($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $cliente = DadosCliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required',
            'dataNascimento' => 'required',
            'cep' => 'required',
            'numCasa' => 'required',
            'rua' => 'required',
            'bairro' => 'required',
            'cidade' => 'required',
            'uf' => 'required'
        ]);

        $cliente = DadosCliente::findOrFail($id);

        $cliente->update([
            'nome' => $request->nome,
            'dataNascimento' => $request->dataNascimento,
            'cep' => $request->cep,
            'numCasa' => $request->numCasa,
            'rua' => $request->rua,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'uf' => $request->uf
        ]);

        return redirect()->route('clientes.index')
            ->with('update', 'Cliente atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $cliente = DadosCliente::findOrFail($id);

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('delete', 'Cliente excluído!!');
    }
}