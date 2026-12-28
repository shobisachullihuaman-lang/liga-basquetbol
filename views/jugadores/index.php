<h1>Jugadores de <?= e($equipo['nombre']) ?></h1>
<form method="post" action="?r=jugadores.guardar&equipo=<?= e($equipo['id']) ?>&id=<?= e($editar['id'] ?? 0) ?>"><?= csrf() ?>
  <input name="nombre" placeholder="Nombre" maxlength="80" value="<?= e($editar['nombre'] ?? '') ?>" required>
  <input type="number" name="numero" placeholder="Número" min="0" max="99" value="<?= e($editar['numero'] ?? '') ?>" required>
  <select name="posicion">
  <?php foreach (\App\Controllers\JugadorController::POSICIONES as $pos): ?>
    <option <?= ($editar['posicion'] ?? '') === $pos ? 'selected' : '' ?>><?= e($pos) ?></option>
  <?php endforeach ?>
  </select>
  <button><?= $editar ? 'Actualizar' : 'Agregar' ?></button>
</form>
<div class="scroll"><table>
<tr><th>#</th><th>Nombre</th><th>Posición</th><th>Acciones</th></tr>
<?php foreach ($jugadores as $j): ?>
<tr><td><?= e($j['numero']) ?></td><td><?= e($j['nombre']) ?></td><td><?= e($j['posicion']) ?></td><td>
  <a href="?r=jugadores&equipo=<?= e($equipo['id']) ?>&id=<?= e($j['id']) ?>">Editar</a>
  <form class="inline" method="post" action="?r=jugadores.eliminar&equipo=<?= e($equipo['id']) ?>&id=<?= e($j['id']) ?>" onsubmit="return confirm('¿Eliminar jugador?')"><?= csrf() ?><button>Eliminar</button></form>
</td></tr>
<?php endforeach ?>
</table></div>
