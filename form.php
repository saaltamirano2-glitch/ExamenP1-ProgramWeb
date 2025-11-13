<?php
// procesar.php - recibe POST y calcula total correctamente

function toFloat($v) {
  return floatval(str_replace(',', '.', $v));
}

// Recibir datos principales del comprador
$cedula  = isset($_POST['cedula']) ? trim($_POST['cedula']) : '';
$nombres = isset($_POST['nombres']) ? trim($_POST['nombres']) : '';
$fecha   = isset($_POST['fecha'])   ? $_POST['fecha']       : '';

// Inicializar productos
$productos = [];
$total = 0.0;

// Recibir arrays de productos y cantidades
if (isset($_POST['producto']) && isset($_POST['cantidad'])) {
  $productosForm = $_POST['producto'];
  $cantidadesForm = $_POST['cantidad'];

  // Recorrer los arrays paralelamente
  for ($i = 0; $i < count($productosForm); $i++) {
    $precio = toFloat($productosForm[$i]);
    $cantidad = intval($cantidadesForm[$i]);

    if ($precio > 0 && $cantidad > 0) {
      $subtotal = $precio * $cantidad;
      $productos[] = [
        'precio' => $precio,
        'cantidad' => $cantidad,
        'subtotal' => $subtotal
      ];
      $total += $subtotal;
    }
  }
}

// Formato de dinero
function formatMoney($v) {
  return number_format($v, 2, '.', ',');
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Resultado de la Compra</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #121212;
      color: #e0e0e0;
      margin: auto;
      width: 800px;
    }
    h1 {
      color: #00b4d8;
      text-align: center;
    }
    h2 {
      color: #0096c7;
      margin-top: 30px;
      text-align: center;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 0 auto;
      background: #1e1e1e;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.6);
    }
    th, td {
      border: 1px solid #333;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #2a2a2a;
      color: #00b4d8;
    }
    td {
      background: #1f1f1f;
    }
    a {
      display: inline-block;
      margin-top: 20px;
      color: #00b4d8;
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      color: #90e0ef;
    }
    .datos {
      max-width: 600px;
      margin: 0 auto 20px auto;
      background: #1a1a1a;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 8px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>
  <h1>🧾 Detalle de la Compra</h1>

  <div class="datos">
    <p><strong>Cédula:</strong> <?php echo htmlspecialchars($cedula); ?></p>
    <p><strong>Apellidos y Nombres:</strong> <?php echo htmlspecialchars($nombres); ?></p>
    <p><strong>Fecha de compra:</strong> <?php echo htmlspecialchars($fecha); ?></p>
  </div>

  <h2>🛍️ Productos adquiridos</h2>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Precio unitario (USD)</th>
        <th>Cantidad</th>
        <th>Subtotal (USD)</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($productos) === 0): ?>
        <tr><td colspan="4" style="text-align:center;">No se detectaron productos seleccionados.</td></tr>
      <?php else: ?>
        <?php foreach ($productos as $idx => $p): ?>
          <tr>
            <td><?php echo $idx + 1; ?></td>
            <td><?php echo formatMoney($p['precio']); ?></td>
            <td><?php echo $p['cantidad']; ?></td>
            <td><?php echo formatMoney($p['subtotal']); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" style="text-align:right;"><strong>TOTAL</strong></td>
          <td><strong><?php echo formatMoney($total); ?> USD</strong></td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="text-align:center;">
    <a href="index.html">← Volver a la tienda</a>
  </div>
</body>
</html>
