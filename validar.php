<?php
  $usuario=$_POST['usuario'];
  $contraseña=$_POST['contraseña'];
  session_start();
  $_SESSION['usuario']=$usuario;
  
  $conexion=mysqli_connect("localhost","root", "", "form");
  $consulta="SELECT * FROM tabla_form where usuario='$usuario' and contraseña='$contraseña'";

  $resultado=mysqli_query($conexion,$consulta);

  $filas=mysqli_num_rows($resultado);

  if ($filas){
    header("location:tienda1.html");

  } else {
   ?>
    <?php
    include('index.html');
    ?>
    <h1>ERROR EN ACCESO DE ARTICULOS</h1>
    <?php
  }
?>  




