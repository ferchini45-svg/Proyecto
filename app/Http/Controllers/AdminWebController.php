<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pelicula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Cliente;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordGeneradoMail;


class AdminWebController extends Controller
{

    public function loginForm(){
        return view('admin.login');
    }

    public function login(Request $req){

        $admin = Admin::where('email',$req->email)->first();

        if(!$admin || !Hash::check($req->password,$admin->password)){
            return back()->with('error','Credenciales incorrectas');
        }

        session(['admin'=>$admin->id]);

        return redirect('/admin/dashboard');
    }

    public function dashboard(){
        return view('admin.dashboard');
    }

    public function peliculas(){
        $peliculas = Pelicula::all();
        return view('admin.peliculas',compact('peliculas'));
    }

    public function create(){
        return view('admin.create');
    }

    public function store(Request $req){

        $ruta = $req->file('imagen')->store('peliculas','public');

        Pelicula::create([
            'titulo'=>$req->titulo,
            'descripcion'=>$req->descripcion,
            'categoria'=>$req->categoria,
            'youtube_url'=>$req->youtube_url,
            'imagen'=>$ruta,
            'estado'=>1
        ]);

        return redirect('/admin/peliculas');
    }

    public function edit($id){
        $pelicula = Pelicula::findOrFail($id);
        return view('admin.edit',compact('pelicula'));
    }

    public function update(Request $req,$id){

        $pelicula = Pelicula::findOrFail($id);

        if($req->hasFile('imagen')){
            $ruta = $req->file('imagen')->store('peliculas','public');
            $pelicula->imagen = $ruta;
        }

        $pelicula->update($req->except('imagen'));

        return redirect('/admin/peliculas');
    }

    public function delete($id){
        Pelicula::destroy($id);
        return back();
    }

    public function toggle($id){
        $p = Pelicula::findOrFail($id);
        $p->estado = !$p->estado;
        $p->save();
        return back();
    }

    public function clientes(){
    $clientes = Cliente::all();
    return view('admin.clientes',compact('clientes'));
}

public function guardarCliente(Request $req){

    $password = Str::random(8);

    Cliente::create([
        'nombre'=>$req->nombre,
        'email'=>$req->email,
        'password'=>bcrypt($password),
        'estado'=>1
    ]);

    Mail::to($req->email)->send(new PasswordGeneradoMail($password));

    return back()->with('generated_pass',$password);
}

public function toggleCliente($id){
    $c = Cliente::findOrFail($id);
    $c->estado = !$c->estado;
    $c->save();
    return back();
}

public function deleteCliente($id){
    Cliente::destroy($id);
    return back();
}

public function usuarios(){
    $usuarios = Admin::all();
    return view('admin.usuarios',compact('usuarios'));
}

public function guardarUsuario(Request $req){

    $password = Str::random(8);

    Admin::create([
        'nombre'=>$req->nombre,
        'email'=>$req->email,
        'password'=>bcrypt($password),
        'estado'=>1
    ]);

    Mail::to($req->email)->send(new PasswordGeneradoMail($password));

     return back()->with('generated_pass',$password);
}

public function toggleUsuario($id){
    $u = Admin::findOrFail($id);
    $u->estado = !$u->estado;
    $u->save();
    return back();
}

public function deleteUsuario($id){
    Admin::destroy($id);
    return back();
}



    public function logout(){
        session()->forget('admin');
        return redirect('/admin/login');
    }
}