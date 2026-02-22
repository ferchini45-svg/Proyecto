<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: 'Segoe UI', sans-serif;
}

body{
display:flex;
background:#eef1f5;
}

/* SIDEBAR */

.sidebar{
width:240px;
height:100vh;
background:linear-gradient(180deg,#111,#1f2937);
color:white;
position:fixed;
}

.logo{
text-align:center;
padding:20px;
font-size:22px;
font-weight:bold;
border-bottom:1px solid rgba(255,255,255,0.1);
}

.menu{
margin-top:10px;
}

.menu a{
display:block;
padding:15px 20px;
color:#cbd5e1;
text-decoration:none;
transition:.3s;
}

.menu a:hover{
background:#2563eb;
color:white;
padding-left:28px;
}

/* CONTENT */

.content{
margin-left:240px;
width:100%;
}

/* TOPBAR */

.topbar{
height:60px;
background:white;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 25px;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.topbar-title{
font-weight:600;
color:#111;
}

.user{
color:#555;
font-size:14px;
}

/* PAGE */

.page{
padding:30px;
}

/* CARDS */

.card{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.06);
margin-bottom:20px;
}

/* BUTTON */

button{
background:#2563eb;
color:white;
border:none;
padding:10px 18px;
border-radius:8px;
cursor:pointer;
font-weight:600;
}

button:hover{
background:#1d4ed8;
}

/* INPUT */

input{
width:100%;
padding:10px;
margin-bottom:12px;
border-radius:8px;
border:1px solid #d1d5db;
outline:none;
}

input:focus{
border-color:#2563eb;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

th{
background:#2563eb;
color:white;
text-align:left;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f1f5f9;
}

/* ACTION LINKS */

.action{
margin-right:10px;
text-decoration:none;
font-weight:600;
}

.edit{ color:#2563eb; }
.delete{ color:#dc2626; }
.toggle{ color:#059669; }

.alert{
background:#dcfce7;
color:#166534;
padding:12px;
border-radius:10px;
margin-bottom:15px;
}

</style>
</head>

<body>

<div class="sidebar">

<div class="logo">ADMIN PANEL</div>

<div class="menu">
<a href="{{ route('admin.dashboard') }}">Dashboard</a>
<a href="/admin/peliculas/create">Nueva Pelicula</a>
<a href="{{ route('peliculas.index') }}">Películas</a>
<a href="{{ route('clientes.index') }}">Clientes</a>
<a href="{{ route('usuarios.index') }}">Usuarios</a>
<a href="{{ route('admin.logout') }}">Cerrar sesión</a>
</div>

</div>

<div class="content">

<div class="topbar">
<div class="topbar-title">Panel Administrativo</div>
<div class="user">Administrador</div>
</div>

<div class="page">
@yield('contenido')
</div>

</div>

</body>
</html>

