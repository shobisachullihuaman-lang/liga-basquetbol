<h1>Tabla de posiciones</h1>
<div class="scroll"><table>
<tr><th>Equipo</th><th>PJ</th><th>PG</th><th>PP</th><th>PF</th><th>PC</th><th>Dif</th><th>Prom.</th></tr>
<?php foreach ($posiciones as $f): ?>
<tr><td><?= e($f['nombre']) ?></td><td><?= $f['pj'] ?></td><td><?= $f['pg'] ?></td><td><?= $f['pp'] ?></td>
<td><?= $f['pf'] ?></td><td><?= $f['pc'] ?></td><td><?= $f['pf'] - $f['pc'] ?></td>
<td><?= $f['pj'] ? number_format($f['pf'] / $f['pj'], 1) : '-' ?></td></tr>
<?php endforeach ?>
</table></div>
<p>PF/PC: puntos a favor y en contra. Prom.: puntos anotados por partido.</p>
