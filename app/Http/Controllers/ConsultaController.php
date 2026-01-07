<?php

namespace App\Http\Controllers;

use App\Models\Consultas;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([

            'nome'=> ['required','max:50'],
            'email'=> ['required','max:100'],
            'data'=> ['required'],
            'especialidade'=> ['required'],
            'telefone'=> ['required', 'max:9'],
            'descricao'=> ['required', 'max:150']
        ]);

        $codigo = uniqid();
        
        $consulta = new Consultas ();
        $consulta->nome = $request->nome;
        $consulta->email = $request->email;
        $consulta->data = $request->data;
        $consulta->especialidade = $request->especialidade;
        $consulta->telefone = $request->telefone;
        $consulta->descricao = $request->descricao;
        $consulta->codigo = $codigo;

        
        $consulta->save();

        // $codigo = Consultas::where('codigo',$codigo);

        // $busca =  Consultas::where('codigo', $codigo);
        $busca =  Consultas::find($codigo);

           return redirect()->route('home',compact('busca'))
          ->with('success', 'Consulta agendada com sucesso, se cometeu erros, pode alterar os dados, use o código de consulta para ediar '.$codigo);

         
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $consulta= Consultas::find($id);
        $consulta->delete();
        return redirect()->back();
    
    }
}

