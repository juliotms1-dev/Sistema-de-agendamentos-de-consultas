<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Administradores;
use App\Models\Consultas;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class AuthAdminController extends Controller
{
    //

    public function index() {
        return view('admin/login');
    }

    public function login (Request $request) {

        
$validated =  $request->validate([
    'telefone'=> 'required|max:9',
    'senha'=> 'required|min:6'
]);



        // if(Auth::attempt($validated, $request->remember)) {

           if ( 
            
            $user = DB::table('administradores')                
            ->where(
                'telefone', $validated['telefone']
                )
            ->where('senha', $validated['senha'])
            ->first()
            
            ) {
               $request->session()->regenerate();
               $consultas = Consultas::all(); 
               return view('admin/dashboard', compact('consultas'));
           }
        //    if ( $user = Administradores::where('telefone', $validated['telefone'])->first()) {
        //        $request->session()->regenerate();
        //        $consultas = Consultas::all(); 
        //        return view('admin/dashboard', compact('consultas'));
        //    }

            // return response()->json(['message'=> 'Bem-Vindo '.auth()->$user()->name], 200 );
        // }


        return redirect()->back();

        // dd($request->all());

    }
}
