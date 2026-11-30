<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/cargar_preferencias.php';

$archivoMenuActivo = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$idVeterinarioActivo = (int)($idPerfil ?? $_SESSION['id_veterinario'] ?? $_SESSION['id_perfil'] ?? $_GET['id'] ?? 1);
$queryStringId = $idVeterinarioActivo > 0 ? '?id=' . $idVeterinarioActivo : '';

$nombreVeterinario = $_SESSION['nombre_usuario'] ?? 'Dra. Laura Aroca';
$tituloVeterinario = $_SESSION['rol_usuario'] ?? 'Veterinaria';
$fotoVeterinario = $_SESSION['avatar_usuario'] ?? 'ruta/avatar-doctora.jpg';
$terminoBusqueda = trim($_GET['busqueda'] ?? '');

if ($idVeterinarioActivo > 0) {
    if (isset($pdo) && ($pdo instanceof PDO)) {
        $stmt = $pdo->prepare("SELECT nombre, titulo, foto FROM veterinario WHERE veterinario_id = :veterinario_id LIMIT 1");
        $stmt->execute([':veterinario_id' => $idVeterinarioActivo]);
        if ($datosVet = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $nombreVeterinario = !empty($datosVet['nombre']) ? $datosVet['nombre'] : $nombreVeterinario;
            $tituloVeterinario = !empty($datosVet['titulo']) ? $datosVet['titulo'] : $tituloVeterinario;
            $fotoVeterinario = !empty($datosVet['foto']) ? $datosVet['foto'] : $fotoVeterinario;
        }
    } elseif (isset($conn) && ($conn instanceof mysqli)) {
        $stmt = $conn->prepare("SELECT nombre, titulo, foto FROM veterinario WHERE veterinario_id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('i', $idVeterinarioActivo);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($datosVet = $resultado->fetch_assoc()) {
                $nombreVeterinario = !empty($datosVet['nombre']) ? $datosVet['nombre'] : $nombreVeterinario;
                $tituloVeterinario = !empty($datosVet['titulo']) ? $datosVet['titulo'] : $tituloVeterinario;
                $fotoVeterinario = !empty($datosVet['foto']) ? $datosVet['foto'] : $fotoVeterinario;
            }
            $stmt->close();
        }
    }
}