<?php
session_start();
?>


<!DOCTYPE html>
<html>
<head>

<title>Sistema Escolar</title>

<!-- Bootstrap para diseño -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body text-center">
<img src="imagenes/logo.png" class="logo-inicio mb-3"width="159" height="100">

<h1 class="mb-4">Sistema Escolar</h1>
<p>Panel de Acceso</p>

<!-- Botones principales -->
<a href="login.php" class="btn btn-primary">Iniciar Sesión</a>

</div>
</div>
</div>


<style>
body {
  margin: 0;
  height: 100vh;
  background-image: url("imagenes/fondo6.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}
</style>
</body>
</html>
