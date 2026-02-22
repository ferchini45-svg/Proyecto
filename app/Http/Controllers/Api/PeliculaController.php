<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelicula;

class PeliculaController extends Controller
{
    // LISTAR TODAS
    public function index()
{
    return Pelicula::where('estado', 1)->get();
}

    // MOSTRAR UNA
    public function show($id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){
            return response()->json(["mensaje"=>"Película no encontrada"],404);
        }

        return response()->json($pelicula,200);
    }

    // CREAR
    public function store(Request $request)
{
    $request->validate([
        'titulo'=>'required',
        'descripcion'=>'required',
        'categoria'=>'required',
        'youtube_url'=>'required',
        'imagen'=>'required|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if($request->hasFile('imagen')){
        $ruta = $request->file('imagen')->store('peliculas','public');
    }

    $pelicula = Pelicula::create([
        'titulo'=>$request->titulo,
        'descripcion'=>$request->descripcion,
        'categoria'=>$request->categoria,
        'youtube_url'=>$request->youtube_url,
        'imagen'=>$ruta,
        'estado'=>1
    ]);

    return $pelicula;
}

    // ACTUALIZAR
    public function update(Request $request,$id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){
            return response()->json(["mensaje"=>"Película no encontrada"],404);
        }

        $pelicula->update($request->all());

        return response()->json($pelicula,200);
    }

    // ELIMINAR
    public function destroy($id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){
            return response()->json(["mensaje"=>"Película no encontrada"],404);
        }

        $pelicula->delete();

        return response()->json(["mensaje"=>"Película eliminada"],200);
    }

    // ACTIVAR / DESACTIVAR
    public function toggle($id)
    {
        $pelicula = Pelicula::find($id);

        if(!$pelicula){
            return response()->json(["mensaje"=>"Película no encontrada"],404);
        }

        $pelicula->estado = !$pelicula->estado;
        $pelicula->save();

        return response()->json($pelicula,200);
    }
}