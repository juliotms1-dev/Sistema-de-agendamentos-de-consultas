<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('doctor/dashboard');
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin/add-doctor');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());

  $request->validate([
            'nome' => 'required|string|max:100',
            'telefone'=> 'required|max:9|unique:doctors,telefone',
            'email'=> 'required|email|unique:doctors,email',
            'senha'=> 'required|min:6|confirmed',
            'morada' => 'required|string|max:100',
            'especialidade' => 'required|string|max:100',
            'foto' => 'required'
        ]);

        $arquivo = $request->file('foto');
        $nomeArquivo= uniqid().'-oneHealth.'.$arquivo->getClientOriginalExtension();
        $arquivo->move(public_path('uploads'),$nomeArquivo);
        $arquivo = 'uploads'.$nomeArquivo;

        $doctor = new Doctor();
        $doctor->nome= $request->nome;
        $doctor->telefone= $request->telefone;
        $doctor->email= $request->email;
        $doctor->senha= Hash::make($request->senha);
        $doctor->morada= $request->morada;
        $doctor->especialidade= $request->especialidade;
        $doctor->foto= $request->foto;
        
        $doctor->save();

        // $doctor = Doctor::create([

        //     'nome'=> $validated['nome'],
        //     'telefone'=> $validated['telefone'],
        //     'email'=> $validated['email'],
        //     'senha'=> Hash::make($validated['senha']),
        //     'morada' => $validated['morada'],
        //     'especialidade' => $validated['especialidade'],
        //     'foto' => $validated['foto'],
        // ]);

        // if ($validated['email']==false) {

        //     return response()->json(['ok'=> false, 'message' => 'Escolha um outro email']);
        // }
        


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
    }
}
