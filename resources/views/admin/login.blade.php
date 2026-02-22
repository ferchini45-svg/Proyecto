<h2>Login Admin</h2>

@if(session('error'))
{{ session('error') }}
@endif

<form method="POST" action="/admin/login">
@csrf
<input name="email" placeholder="correo">
<input name="password" type="password" placeholder="password">
<button>Entrar</button>
</form>