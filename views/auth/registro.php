<h1>Registro</h1>
<form method="post" action="?r=registro"><?= csrf() ?>
  <input name="nombre" placeholder="Nombre" maxlength="80" required><br>
  <input type="email" name="email" placeholder="Correo" maxlength="120" required><br>
  <input type="password" name="password" placeholder="Contraseña (mín. 8)" minlength="8" required><br>
  <button>Registrarme</button>
</form>
<p><a href="?r=login">Ya tengo cuenta</a></p>
