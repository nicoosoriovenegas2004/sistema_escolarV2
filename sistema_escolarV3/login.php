<?php
session_start();
include("conexion.php");

if(isset($_POST['correo'])){

$correo=$_POST['correo'];
$password=$_POST['password'];

$sql="SELECT * FROM usuarios where correo='$correo' AND password='$password'";
$resultado=mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado)>0){

$_SESSION['usuario']=$correo;
header("Location:dashboard.php");

}else{

$error="Datos Incorrectos";
}
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-ligth">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<img src="imagenes/logo.png" class="logo-inicio mb-3"width="159" height="100">

<h3>Iniciar de Sesión</h3>

<?php if(isset($error)){ echo "<div class='alert alert-danger'>$error</div>";}?>

<form method="POST">

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo">

<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña">

<button class="btn btn-success">Ingresar</button>

<a href="recuperar.php" class="btn btn-link">¿Olvidaste tu contraseña?</a>

</form>

</div>
</div>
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


