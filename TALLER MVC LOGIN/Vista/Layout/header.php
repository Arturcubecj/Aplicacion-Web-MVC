<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taller de Gestión de Alumnos</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <a class="navbar-brand" href="index.php?accion=inicio">Inicio</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menuNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuNavbar">
      <ul class="navbar-nav mr-auto">

        <!-- Reportes -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="reportesDropdown" role="button" data-toggle="dropdown">Reportes</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="#">Reporte diario</a>
            <a class="dropdown-item" href="#">Reporte mensual</a>
            <a class="dropdown-item" href="#">Reporte anual</a>
          </div>
        </li>

        <!-- Perfil -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="perfilDropdown" role="button" data-toggle="dropdown">Perfil</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="#">Ver perfil</a>
            <a class="dropdown-item" href="#">Editar datos</a>
            <a class="dropdown-item" href="#">Cambiar contraseña</a>
          </div>
        </li>

        <!-- Ayuda -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="ayudaDropdown" role="button" data-toggle="dropdown">Ayuda</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="#">Manual de usuario</a>
            <a class="dropdown-item" href="#">Soporte técnico</a>
            <a class="dropdown-item" href="#">Preguntas frecuentes</a>
          </div>
        </li>
        
        <li class="nav-item">
          <a class="nav-link text-danger" href="index.php?accion=logout">Cerrar sesión</a>
        </li>

      </ul>

      <?php if (isset($_SESSION['usuario']['usuario'])): ?>
        <span class="navbar-text text-white ml-auto">
          <?= $_SESSION['usuario']['usuario'] ?>
        </span>
      <?php endif; ?>

    </div>
  </div>
</nav>