<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use CommonPatitasWeb\Constants;
use CommonPatitasWeb\UsuarioSesion;
use CommonPatitasWeb\VeterinarioSesion;

$usuarioSesion = UsuarioSesion::getUsuarioSesion();
$veterinarioSesion = VeterinarioSesion::getVeterinarioSesion();

include_once("../../Common.PatitasWeb/ValidarAccesoGeneral.php");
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

  <nav class="navbar navbar-expand-lg bg-primary mb-4" data-bs-theme="dark">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="../dist/img/logo.png" alt="Logo" width="24" height="24" class="d-inline-block align-text-top me-2">
        Patitas
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav w-100 mb-2 mb-lg-0">
          <?php
          if ($usuarioSesion != null) { ?>

            <?php if ($usuarioSesion["Rol"] == Constants::$NOMBRE_ROL_DUENIO) { ?>
              <li class="nav-item">
                <a class="nav-link" href="mascotas.php">Mis Mascotas</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="agendar-consulta.php">Agendar Consulta</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="mis-consultas-duenio.php">Mis Consultas</a>
              </li>
            <?php } ?>

            <?php if ($usuarioSesion["Rol"] == Constants::$NOMBRE_ROL_VETERINARIO) { ?>
              <li class="nav-item">
                <a class="nav-link" href="dashboard-veterinario.php">Dashboard</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="mis-consultas-veterinario.php">Mis consultas</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="medicamentos.php">Medicamentos</a>
              </li>
            <?php } ?>

            <li class="nav-item dropdown ms-auto">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= $usuarioSesion["Nombre"] . ' ' . $usuarioSesion["ApellidoPaterno"] ?>
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item text-danger" href="../Pantallas/logout.php">Cerrar sesión</a>
                </li>
              </ul>
            </li>
          <?php } else { ?>
            <div class="ms-auto d-flex">
              <li class="nav-item ">
                <a class="nav-link" href="../Pantallas/login.php">Iniciar sesión</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../Pantallas/signup.php">Registrarse</a>
              </li>
            </div>
          <?php } ?>
      </div>
    </div>
  </nav>

  <main class="container py-4">