<h1>Partidos</h1>
<form method="post" action="?r=partidos.guardar&id=<?= e($editar['id'] ?? 0) ?>"><?= csrf() ?>
  <input type="date" name="fecha" value="<?= e($editar['fecha'] ?? '') ?>" required>
  <?php foreach (['local_id' => 'Local', 'visitante_id' => 'Visitante'] as $campo => $etiqueta): ?>
  <select name="<?= $campo ?>" required>
    <option value=""><?= $etiqueta ?></option>
    <?php foreach ($equipos as $q): ?>
    <option value="<?= e($q['id']) ?>" <?= ($editar[$campo] ?? null) == $q['id'] ? 'selected' : '' ?>><?= e($q['nombre']) ?></option>
    <?php endforeach ?>
  </select>
  <?php endforeach ?>
  <input type="number" min="0" name="puntos_local" placeholder="Pts local" value="<?= e($editar['puntos_local'] ?? '') ?>">
  <input type="number" min="0" name="puntos_visitante" placeholder="Pts visitante" value="<?= e($editar['puntos_visitante'] ?? '') ?>">
  <button><?= $editar ? 'Actualizar' : 'Registrar' ?></button>
</form>
<div class="scroll"><table>
<tr><th>Fecha</th><th>Partido</th><th>Resultado</th><th>Acciones</th></tr>
<?php foreach ($partidos as $p): ?>
<tr><td><?= e($p['fecha']) ?></td><td><?= e($p['local']) ?> vs <?= e($p['visitante']) ?></td>
<td><?= $p['puntos_local'] === null ? 'Programado' : e($p['puntos_local']) . ' - ' . e($p['puntos_visitante']) ?></td><td>
  <a href="?r=partidos&id=<?= e($p['id']) ?>">Editar</a>
  <form class="inline" method="post" action="?r=partidos.eliminar&id=<?= e($p['id']) ?>" onsubmit="return confirm('¿Eliminar partido?')"><?= csrf() ?><button>Eliminar</button></form>
</td></tr>
<?php endforeach ?>
</table></div>
