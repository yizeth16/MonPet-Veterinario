<header class="encabezado-superior">
    <div class="marca-logo">
        <div class="logo-box">
            <i class="fa-solid fa-paw"></i>
        </div>
        <div class="texto-logo">
            <span class="titulo-marca">MonVet</span>
            <p class="eslogan-marca">Amor que cambia vidas</p>
        </div>
    </div>

    <div class="contenedor-buscador">
        <form action="buscar.php" method="GET" class="formulario-busqueda">
            <input type="hidden" name="id" value="<?= $idVeterinarioActivo ?>">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="search"
                name="busqueda"
                class="campo-busqueda"
                placeholder="Buscar mascota, historia o refugio..."
                value="<?= htmlspecialchars($terminoBusqueda) ?>">
        </form>
    </div>

    <div class="acciones-usuario">
        <button type="button" class="boton-notificaciones" aria-label="Notificaciones">
            <i class="fa-solid fa-bell"></i>
        </button>

        <div class="perfil-usuario">
            <img src="<?= htmlspecialchars($fotoVeterinario) ?>" alt="Foto de <?= htmlspecialchars($nombreVeterinario) ?>" class="avatar-usuario">
            <div class="info-usuario">
                <span class="nombre-usuario"><?= htmlspecialchars($nombreVeterinario) ?></span>
                <span class="rol-usuario"><?= htmlspecialchars($tituloVeterinario) ?></span>
            </div>
            <span class="flecha-desplegable">⌄</span>
        </div>
    </div>
</header>

<div class="contenedor-principal">
    <aside class="barra-lateral">
        <nav class="navegacion-principal">
            <ul class="lista-menu">
                <li class="item-menu <?= $archivoMenuActivo === 'index.php' ? 'activo' : '' ?>">
                    <a href="index.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-house"></i></span>
                        <span class="texto-menu">Inicio</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'citas.php' ? 'activo' : '' ?>">
                    <a href="citas.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-calendar"></i></span>
                        <span class="texto-menu">Citas veterinarias</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'historias.php' ? 'activo' : '' ?>">
                    <a href="historias.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-file-lines"></i></span>
                        <span class="texto-menu">Historias clinicas</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'actualizar_salud.php' ? 'activo' : '' ?>">
                    <a href="../actualizar_salud.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-stethoscope"></i></span>
                        <span class="texto-menu">Actualizar salud</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'jornadas.php' ? 'activo' : '' ?>">
                    <a href="jornadas.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-hospital"></i></span>
                        <span class="texto-menu">Jornadas</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'mascotas.php' ? 'activo' : '' ?>">
                    <a href="mascotas.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-paw"></i></span>
                        <span class="texto-menu">Mascotas</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'reportes_vet.php' ? 'activo' : '' ?>">
                    <a href="reportes_vet.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-chart-bar"></i></span>
                        <span class="texto-menu">Reportes</span>
                    </a>
                </li>
                <li class="item-menu <?= $archivoMenuActivo === 'mensajes.php' ? 'activo' : '' ?>">
                    <a href="mensajes.php<?= $queryStringId ?>" class="enlace-menu">
                        <span class="icono-menu"><i class="fa-solid fa-envelope"></i></span>
                        <span class="texto-menu">Mensajes</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>