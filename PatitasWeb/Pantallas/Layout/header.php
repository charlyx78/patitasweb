<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use CommonPatitasWeb\UsuarioSesion;

$usuarioSesion = UsuarioSesion::getUsuarioSesion();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patitas</title>
  <link rel="stylesheet" href="/PatitasWeb/PatitasWeb/node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/PatitasWeb/PatitasWeb/node_modules/sweetalert2/dist/sweetalert2.min.css">

  <script src="/PatitasWeb/PatitasWeb/node_modules/jquery/dist/jquery.min.js"></script>
</head>

<body>

  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Patitas</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
          </li>

          <?php
          if ($usuarioSesion != null) { ?>
            
            <?php if ($usuarioSesion->EsVeterinario == 0) { ?>
              <li class="nav-item">
                <a class="nav-link" href="mascotas.php">Mis mascotas</a>
              </li>
            <?php } ?>

            <li class="nav-item dropdown me-auto">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= $usuarioSesion->Nombre . ' ' . $usuarioSesion->ApellidoPaterno ?>
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item text-danger" href="../Pantallas/logout.php">Cerrar sesión</a>
                </li>
              </ul>
            </li>
          <?php } else { ?>
            <li class="nav-item me-auto">
              <a class="nav-link" href="../Pantallas/login.php">Iniciar sesión</a>
            </li>
            <li class="nav-item me-auto">
              <a class="nav-link" href="../Pantallas/signup.php">Registrarse</a>
            </li>
          <?php } ?>
      </div>
    </div>
  </nav>

  <main class="container py-4">