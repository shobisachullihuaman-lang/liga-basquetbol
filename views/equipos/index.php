<h1>Equipos</h1>
<form method="post" action="?r=equipos.guardar&id=<?= e($editar['id'] ?? 0) ?>"><?= csrf() ?>
  <input name="nombre" placeholder="Nombre" maxlength="80" value="<?= e($editar['nombre'] ?? '') ?>" required>
  <input name="ciudad" placeholder="Ciudad" maxlength="80" value="<?= e($editar['ciudad'] ?? '') ?>" required>
  <button><?= $editar ? 'Actualizar' : 'Crear' ?></button>
</form>
<div class="scroll"><table>
<tr><th>Nombre</th><th>Ciudad</th><th>Acciones</th></tr>
<?php foreach ($equipos as $q): ?>
<tr><td><?= e($q['nombre']) ?></td><td><?= e($q['ciudad']) ?></td><td>
  <a href="?r=jugadores&equipo=<?= e($q['id']) ?>">Jugadores</a> ·
  <a href="?r=equipos&id=<?= e($q['id']) ?>">Editar</a>
  <form class="inline" method="post" action="?r=equipos.eliminar&id=<?= e($q['id']) ?>" onsubmit="return confirm('¿Eliminar equipo y sus jugadores?')"><?= csrf() ?><button>Eliminar</button></form>
</td></tr>
<?php endforeach ?>
</table></div>
