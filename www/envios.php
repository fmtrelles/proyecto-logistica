<?php
// Credenciales obtenidas desde variables de entorno (definidas en compose.yaml / .env)
$host = getenv('DB_HOST') ?: 'mysql';
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass, $db, 3306);

if ($conn->connect_errno) {
    http_response_code(500);
    die("Error de conexión con MySQL: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');

$res = $conn->query("SELECT id, codigo, cliente, origen, destino, peso, costo, estado, fecha_envio FROM envios ORDER BY id");
$envios = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

// Salida JSON opcional: envios.php?format=json
if (($_GET['format'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($envios, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$total = count($envios);
$cuenta = ['Entregado' => 0, 'En tránsito' => 0, 'Pendiente' => 0];
foreach ($envios as $e) { if (isset($cuenta[$e['estado']])) $cuenta[$e['estado']]++; }
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Consulta de envíos - Logística Integral Perú</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;color:#1f2937}
    .wrap{max-width:1000px;margin:30px auto;padding:0 16px}
    h1{margin:0;color:#0b3d91} .sub{color:#4b5563;margin:4px 0 20px}
    .cards{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
    .card{background:#fff;border-radius:10px;padding:16px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06)}
    .card b{display:block;font-size:28px;color:#0b3d91}
    table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06)}
    th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #e5e7eb;font-size:14px}
    th{background:#0b3d91;color:#fff}
    .badge{padding:3px 10px;border-radius:12px;font-size:12px;color:#fff}
    .Entregado{background:#16a34a}.En.tránsito,.Entransito{background:#d97706}.Pendiente{background:#6b7280}
    a{color:#0b3d91}
  </style>
</head>
<body>
<div class="wrap">
  <h1>Logística Integral Perú</h1>
  <div class="sub">Sistema de gestión de envíos &middot; <a href="index.html">Inicio</a> &middot; <a href="envios.php?format=json">Ver JSON</a></div>

  <div class="cards">
    <div class="card">Total<b><?= $total ?></b></div>
    <div class="card">Entregados<b><?= $cuenta['Entregado'] ?></b></div>
    <div class="card">En tránsito<b><?= $cuenta['En tránsito'] ?></b></div>
    <div class="card">Pendientes<b><?= $cuenta['Pendiente'] ?></b></div>
  </div>

  <h2>Consulta de envíos</h2>
  <table>
    <tr><th>Código</th><th>Cliente</th><th>Origen</th><th>Destino</th><th>Peso (kg)</th><th>Costo (S/)</th><th>Estado</th><th>Fecha</th></tr>
    <?php foreach ($envios as $e): ?>
    <tr>
      <td><?= $h($e['codigo']) ?></td>
      <td><?= $h($e['cliente']) ?></td>
      <td><?= $h($e['origen']) ?></td>
      <td><?= $h($e['destino']) ?></td>
      <td><?= number_format((float)$e['peso'], 2) ?></td>
      <td><?= number_format((float)$e['costo'], 2) ?></td>
      <td><span class="badge <?= $e['estado'] === 'En tránsito' ? 'Entransito' : $h($e['estado']) ?>"><?= $h($e['estado']) ?></span></td>
      <td><?= $h($e['fecha_envio']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
