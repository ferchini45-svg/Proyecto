@extends('layouts.admin')
@section('contenido')

<div class="card">

<h2>Registro de Clientes</h2>

@if(session('pass'))
<div class="alert">
Contraseña generada: <b>{{ session('pass') }}</b>
</div>
@endif

<form method="POST" action="{{ route('clientes.store') }}">
@csrf

<input name="nombre" placeholder="Nombre completo" required>

<input name="email" placeholder="Correo electrónico" required>

<input value="{{ session('pass') }}" readonly placeholder="Contraseña generada">

<button type="submit">Registrar Cliente</button>

</form>

</div>



<div class="card">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
<h2>Lista de Clientes</h2>
<span style="color:#666;">Total: {{ count($clientes) }}</span>
</div>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

@foreach($clientes as $c)
<tr>

<td>{{ $c->id }}</td>

<td style="font-weight:600;">{{ $c->nombre }}</td>

<td>{{ $c->email }}</td>

<td>
@if($c->estado)
<span style="color:#059669;font-weight:bold;">Activo</span>
@else
<span style="color:#dc2626;font-weight:bold;">Inactivo</span>
@endif
</td>

<td>

<a class="action toggle"
href="{{ route('clientes.toggle',$c->id) }}">
Cambiar estado
</a>

<a class="action delete"
href="{{ route('clientes.delete',$c->id) }}"
onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
Eliminar
</a>

</td>

</tr>
@endforeach

</table>

</div>

@endsection