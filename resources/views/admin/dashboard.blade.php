@extends('layouts.admin')
@section('contenido')
<div class="card" style="max-width:400px; margin:auto;">

<h1 style="margin-bottom:20px; color:#111;">Panel Administrador</h1>

<ul style="list-style:none; padding:0;">
<li style="margin-bottom:12px;">
    <a href="{{ route('peliculas.create') }}"
    style="display:block; background:#2563eb; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
    Registrar nueva película
    </a>
</li>

<li style="margin-bottom:12px;">
    <a href="{{ route('peliculas.index') }}"
    style="display:block; background:#3b82f6; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
    Consultar películas
    </a>
</li>

<li style="margin-bottom:12px;">
    <a href="{{ route('clientes.index') }}"
    style="display:block; background:#10b981; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
    Clientes
    </a>
</li>

<li style="margin-bottom:12px;">
    <a href="{{ route('usuarios.index') }}"
    style="display:block; background:#f59e0b; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
    Usuarios Admin
    </a>
</li>

<li>
    <a href="{{ route('admin.logout') }}"
    style="display:block; background:#ef4444; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
    Cerrar sesión
    </a>
</li>
</ul>

</div>

@endsection