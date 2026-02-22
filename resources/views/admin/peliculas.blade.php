@extends('layouts.admin')

@section('contenido')

<div class="card">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
<h2>Gestión de Películas</h2>

<a href="{{ route('peliculas.create') }}"
style="background:#2563eb;color:white;padding:10px 18px;border-radius:8px;text-decoration:none;font-weight:600;">
+ Nueva Película
</a>
</div>

<table>
<tr>
<th>ID</th>
<th>Título</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

@foreach($peliculas as $p)
<tr>
<td>{{ $p->id }}</td>

<td style="font-weight:600;">{{ $p->titulo }}</td>

<td>
@if($p->estado)
<span style="color:#059669;font-weight:bold;">Activa</span>
@else
<span style="color:#dc2626;font-weight:bold;">Inactiva</span>
@endif
</td>

<td>

<a class="action edit"
href="{{ route('peliculas.edit',$p->id) }}">
Editar
</a>

<a class="action delete"
href="{{ route('peliculas.delete',$p->id) }}"
onclick="return confirm('¿Seguro que deseas eliminar esta película?')">
Eliminar
</a>

<a class="action toggle"
href="{{ route('peliculas.toggle',$p->id) }}">
Cambiar estado
</a>

</td>
</tr>
@endforeach

</table>

</div>

@endsection