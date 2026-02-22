@extends('layouts.admin')
@section('contenido')

<div class="card">

<h2>Registrar Usuario Administrador</h2>

@if(session('pass'))
<div class="alert">
Contraseña generada: <b>{{ session('pass') }}</b>
</div>
@endif

<form method="POST" action="{{ route('usuarios.store') }}">
@csrf

<input name="nombre" placeholder="Nombre completo" required>

<input name="email" placeholder="Correo electrónico" required>

<input value="{{ session('pass') }}" readonly placeholder="Contraseña generada">

<button type="submit">Registrar Usuario</button>

</form>

</div>



<div class="card">

<h2>Lista de Usuarios Administradores</h2>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

@foreach($usuarios as $u)
<tr>
<td>{{ $u->id }}</td>
<td>{{ $u->nombre }}</td>
<td>{{ $u->email }}</td>
<td>
@if($u->estado)
<span style="color:#059669;font-weight:bold;">Activo</span>
@else
<span style="color:#dc2626;font-weight:bold;">Inactivo</span>
@endif
</td>

<td>

<a class="action toggle" href="{{ route('usuarios.toggle',$u->id) }}">
Cambiar estado
</a>

<a class="action delete"
href="{{ route('usuarios.delete',$u->id) }}"
onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
Eliminar
</a>

</td>

</tr>
@endforeach

</table>

</div>

@endsection