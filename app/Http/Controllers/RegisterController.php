<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function RegistroVista(){
        return view('RegisterViews/registrarusuario');
    }

    public function RegistrarUsuario(Request $request){

        $nombre=$request->nombre;
        $correo=$request->correo;
        $usuario=$request->usuario;
        $contrasennia=$request->contrasennia;

        

        //insertar en la base de datos
        return redirect('/login')
        ->with ('sessionInsertado', '1')
        ->with('Mesage', "Insersion exitosa");
    


        //return redirect('/login')
        //->with ('sessionInsertado', '2')
        //->with('Mesage', "Error en la conexion");

        return redirect('/login')
        ->with ('sessionInsertado', '3')
        ->with('Mesage', "Usuario y/o contraseña incorrectos");
        
        return redirect('/login')
        ->with ('sessionInsertado', 'false')
        ->with('Mesage', "Insersion exitosa");
    }
} 