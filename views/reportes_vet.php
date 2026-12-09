<?php
require_once __DIR__ . '/../controllers/encabezado_menu_controller.php';
require_once __DIR__ . '/../controllers/cargar_preferencias.php';
require_once __DIR__ . '/../configuracion/conexion_ejemplo.php'; 

$temaMostrar = $temaActual ?? $tema ?? 'claro';

// Filtros y paginación
$buscar = trim($_GET['q'] ?? '');
$estadoFiltro = trim($_GET['estado'] ?? 'Todos');
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$porPagina = 4;
$offset = ($pagina - 1) * $porPagina;

$estadosPermitidos = ['Todos', 'completado', 'en proceso', 'pendiente', 'cancelado'];
$estadoNormalizado = strtolower($estadoFiltro);
if (!in_array($estadoNormalizado, array_map('strtolower', $estadosPermitidos), true)) {
    $estadoFiltro = 'Todos';
    $estadoNormalizado = 'todos';
}

// Consulta dinámica segura con prepared statements usando tus tablas reales
$sqlBase = "FROM reporte r
            LEFT JOIN consulta_veterinaria cv
                ON cv.veterinario_id = ?
            LEFT JOIN mascota m
                ON m.mascota_id = cv.mascota_id
            LEFT JOIN raza rz
                ON rz.raza_id = m.raza_id
            WHERE 1=1";

$idVetParam = (int)($idVeterinarioActivo ?? 0);
$params = [$idVetParam];
$types = "i";

if ($buscar !== '') {
    $sqlBase .= " AND (
        COALESCE(m.nombre, '') LIKE ?
        OR COALESCE(rz.nombre, '') LIKE ?
        OR COALESCE(r.tipo_reporte, '') LIKE ?
        OR COALESCE(r.estado, '') LIKE ?
        OR COALESCE(r.descripcion, '') LIKE ?
        OR DATE_FORMAT(cv.fecha_consulta, '%d/%m/%Y') LIKE ?
    )";
    $like = "%{$buscar}%";
    array_push($params, $like, $like, $like, $like, $like, $like);
    $types .= "ssssss";
}

if ($estadoNormalizado !== 'todos') {
    $sqlBase .= " AND LOWER(r.estado) = ?";
    $params[] = $estadoNormalizado;
    $types .= "s";
}

// Total de registros para paginación
$totalReportes = 0;
$sqlCount = "SELECT COUNT(DISTINCT r.reporte_id) AS total " . $sqlBase;
if ($stmtCount = $conn->prepare($sqlCount)) {
    $stmtCount->bind_param($types, ...$params);
    $stmtCount->execute();
    $resCount = $stmtCount->get_result();
    if ($rowCount = $resCount->fetch_assoc()) {
        $totalReportes = (int)$rowCount['total'];
    }
    $stmtCount->close();
}

$totalPaginas = max(1, (int)ceil($totalReportes / $porPagina));
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
    $offset = ($pagina - 1) * $porPagina;
}

// Obtener reportes de la página actual
$reportes = [];
$sqlDatos = "SELECT r.reporte_id,
                    r.documento_reporte,
                    r.tipo_reporte,
                    r.estado,
                    r.descripcion,
                    r.foto AS foto_reporte,
                    r.ubicacion,
                    r.documento_usuario,
                    COALESCE(m.nombre, 'Sin mascota asignada') AS mascota_nombre,
                    COALESCE(rz.nombre, 'General') AS mascota_especie,
                    COALESCE(m.foto, r.foto) AS mascota_foto,
                    MAX(cv.fecha_consulta) AS fecha_consulta
             " . $sqlBase . "
             GROUP BY r.reporte_id, r.documento_reporte, r.tipo_reporte, r.estado,
                      r.descripcion, r.foto, r.ubicacion, r.documento_usuario,
                      m.nombre, rz.nombre, m.foto
             ORDER BY r.reporte_id DESC
             LIMIT ? OFFSET ?";

$paramsDatos = $params;
$paramsDatos[] = $porPagina;
$paramsDatos[] = $offset;
$typesDatos = $types . "ii";

if ($stmtDatos = $conn->prepare($sqlDatos)) {
    $stmtDatos->bind_param($typesDatos, ...$paramsDatos);
    $stmtDatos->execute();
    $resDatos = $stmtDatos->get_result();
    while ($fila = $resDatos->fetch_assoc()) {
        $reportes[] = $fila;
    }
    $stmtDatos->close();
}

function claseEstadoReporte(string $estado): string {
    return match (strtolower(trim($estado))) {
        'completado' => 'estado-completado',
        'en proceso' => 'estado-proceso',
        'pendiente'  => 'estado-pendiente',
        'cancelado'  => 'estado-cancelado',
        default      => 'estado-pendiente',
    };
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes médicos - MonVet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/encabezado_menu.css">
    <link rel="stylesheet" href="../assets/css/reportes_vet.css">
    <link rel="stylesheet" href="../assets/css/tema.css">
</head>
<body class="tema-<?= htmlspecialchars($temaMostrar) ?>" data-tema="<?= htmlspecialchars($temaMostrar) ?>">

    <?php require_once __DIR__ . '/encabezado_menu_vet.php'; ?>

    <main class="contenido-dashboard">
        <section class="banner-reportes">
            <div class="banner-texto">
                <h1>Reportes médicos</h1>
                <p>Registra y consulta el estado de salud de las mascotas del refugio</p>
            </div>
            <div class="banner-imagen">
                <img src="../assets/img/banner-mascotas.jpg" alt="Mascotas del refugio">
            </div>
        </section>

        <section class="tarjeta-reportes">
            <div class="cabecera-reportes">
                <h2>Reportes registrados</h2>
                <a href="nuevo_reporte_vet.php" class="btn-nuevo-reporte">
                    <i class="fa-solid fa-plus"></i>
                    <span>Nuevo reporte</span>
                </a>
            </div>

            <form method="GET" action="" class="barra-filtros-reportes">
                <div class="filtro-busqueda-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="<?= htmlspecialchars($buscar) ?>"
                        placeholder="Buscar por nombre de mascota, estado o fecha...">
                </div>

                <div class="filtro-estado-box">
                    <select name="estado" onchange="this.form.submit()" aria-label="Filtrar por estado">
                        <?php foreach ($estadosPermitidos as $est): ?>
                            <?php $labelEstado = ucfirst($est); ?>
                            <option value="<?= htmlspecialchars($est) ?>" <?= strtolower($estadoFiltro) === strtolower($est) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($labelEstado) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <div class="lista-reportes">
                <?php if (empty($reportes)): ?>
                    <div class="sin-reportes">
                        <i class="fa-regular fa-folder-open"></i>
                        <p>No se encontraron reportes médicos con los filtros actuales.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reportes as $rep): ?>
                        <?php
                            $idRep = (int)$rep['reporte_id'];
                            $nombreMascota = $rep['mascota_nombre'];
                            $especieMascota = $rep['mascota_especie'];
                            $tipoReporte = $rep['tipo_reporte'] ?: 'Control veterinario general';
                            $estadoRep = ucfirst(trim($rep['estado'] ?: 'pendiente'));
                            $fechaRaw = $rep['fecha_consulta'] ?? '';
                            $fechaFormateada = $fechaRaw ? date('d/m/Y - g:i a', strtotime($fechaRaw)) : 'Sin fecha de consulta';
                            $foto = !empty($rep['mascota_foto'])
                                ? '../assets/img/mascotas/' . basename($rep['mascota_foto'])
                                : '../assets/img/mascota-default.jpg';
                            $claseEstado = claseEstadoReporte($estadoRep);
                        ?>
                        <article class="fila-reporte">
                            <div class="fila-reporte-izq">
                                <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($nombreMascota) ?>" class="foto-mascota-reporte">
                                <div class="datos-mascota-reporte">
                                    <div class="linea-nombre-especie">
                                        <strong class="nombre-mascota"><?= htmlspecialchars($nombreMascota) ?></strong>
                                        <span class="badge-especie"><?= htmlspecialchars($especieMascota) ?></span>
                                    </div>
                                    <p class="motivo-reporte"><?= htmlspecialchars($tipoReporte) ?></p>
                                    <span class="fecha-reporte"><?= htmlspecialchars($fechaFormateada) ?></span>
                                </div>
                            </div>

                            <div class="fila-reporte-der">
                                <span class="badge-estado <?= htmlspecialchars($claseEstado) ?>">
                                    <?= htmlspecialchars($estadoRep) ?>
                                </span>
                                <a href="detalle_reporte_vet.php?id=<?= $idRep ?>" class="btn-ver-detalles">
                                    Ver detalles
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php
                $queryBase = $_GET;
                unset($queryBase['pagina']);
                $buildUrl = static function (int $numPag) use ($queryBase): string {
                    $queryBase['pagina'] = $numPag;
                    return '?' . http_build_query($queryBase);
                };
            ?>
            <nav class="paginacion-reportes" aria-label="Paginación de reportes">
                <a
                    href="<?= $pagina > 1 ? htmlspecialchars($buildUrl($pagina - 1)) : '#' ?>"
                    class="btn-paginacion <?= $pagina <= 1 ? 'deshabilitado' : '' ?>">
                    <i class="fa-solid fa-arrow-left-long"></i>
                    <span>Anterior</span>
                </a>

                <div class="numeros-pagina">
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <a
                            href="<?= htmlspecialchars($buildUrl($i)) ?>"
                            class="numero-pag <?= $i === $pagina ? 'activa' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>

                <a
                    href="<?= $pagina < $totalPaginas ? htmlspecialchars($buildUrl($pagina + 1)) : '#' ?>"
                    class="btn-paginacion <?= $pagina >= $totalPaginas ? 'deshabilitado' : '' ?>">
                    <span>Siguiente</span>
                    <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </nav>
        </section>
    </main>

</body>
</html>