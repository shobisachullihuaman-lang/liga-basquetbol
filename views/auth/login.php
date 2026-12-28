<h1>Iniciar sesión</h1>
<form method="post" action="?r=login"><?= csrf() ?>
  <input type="email" name="email" placeholder="Correo" required><br>
  <input type="password" name="password" placeholder="Contraseña" required><br>
  <button>Entrar</button>
</form>
<p><a href="?r=registro">Crear una cuenta</a></p>
