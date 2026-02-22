@extends('layouts.admin')
@section('contenido')

<form method="POST" enctype="multipart/form-data">
@csrf
<input name="titulo" placeholder="Titulo">
<input name="descripcion" placeholder="Descripcion">
<input name="categoria" placeholder="Categoria">
<input name="youtube_url" placeholder="YouTube">
<input type="file" name="imagen">
<button>Guardar</button>
</form>

@endsection