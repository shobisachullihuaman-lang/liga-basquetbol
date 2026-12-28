<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Liga de Básquetbol</title>
<style>
body{font-family:system-ui,sans-serif;max-width:860px;margin:auto;padding:16px;color:#222}
nav{display:flex;gap:14px;flex-wrap:wrap;align-items:center;border-bottom:3px solid #e8701a;padding-bottom:8px}
table{width:100%;border-collapse:collapse;margin-top:16px}td,th{border-bottom:1px solid #ddd;padding:6px;text-align:left}
input,select,button{padding:8px;margin:3px 0;font-size:1rem}button{cursor:pointer}
form.inline{display:inline}.msg{background:#fff3cd;padding:10px;border-radius:6px}.scroll{overflow-x:auto}
</style>
</head>
<body>
<?php if (!empty($_SESSION['usuario'])): ?>
<nav>
  <a href="?r=equipos">Equipos</a><a href="?r=partidos">Partidos</a><a href="?r=estadisticas">Estadísticas</a>
  <span><?= e($_SESSION['usuario']['nombre']) ?></span>
  <form class="inline" method="post" action="?r=logout"><?= csrf() ?><button>Salir</button></form>
</nav>
<?php endif ?>
<?php if ($mensaje): ?><p class="msg"><?= e($mensaje) ?></p><?php endif ?>
<?= $contenido ?>
</body>
</html>
