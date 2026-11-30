<?php
require_once __DIR__ . '/../controllers/encabezado_menu_controller.php';
require_once __DIR__ . '/../controllers/cargar_preferencias.php';

$temaMostrar = $temaActual ?? $tema ?? 'claro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - MonVet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/tema.css">
    <link rel="stylesheet" href="../assets/css/encabezado_menu.css">
</head>
<body class="tema-<?= htmlspecialchars($temaMostrar) ?>" data-tema="<?= htmlspecialchars($temaMostrar) ?>">


    <?php require_once __DIR__ . '/encabezado_menu_vet.php'; ?>

    <main class="contenido-dashboard">
        <h1>Reportes</h1>
        <p>Prueba del encabezado y menú conectados a la BD.</p>
    </main>

</div>

</body>
</html>