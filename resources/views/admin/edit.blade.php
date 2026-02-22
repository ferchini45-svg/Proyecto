@extends('layouts.admin')
@section('contenido')

<form method="POST" enctype="multipart/form-data">
@csrf
<input name="titulo" value="{{$pelicula->titulo}}">
<input name="descripcion" value="{{$pelicula->descripcion}}">
<input name="categoria" value="{{$pelicula->categoria}}">
<input name="youtube_url" value="{{$pelicula->youtube_url}}">
<input type="file" name="imagen">
<button>Actualizar</button>
</form>

@endsection