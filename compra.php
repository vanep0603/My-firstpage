<?php
require 'conexion.php';
$cc = $_POST['cc'] ;
$nombre = $_POST['nombre'] ;
$articulo = $_POST['articulo'] ;


 $query="INSERT INTO venta (cc, nombre, articulo) VALUES ('$cc', '$nombre', '$articulo')";

 ?>
<!DOCTYPE html>
  <html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link REL=StyleSheet HREF="iniciostyle.css" TYPE="text/css">
    <title>COMPRA STORE</title>
    <link rel="shortcut icon" href="logo.jpg">
    <div style="background-color:#000000">
    <center> <img src="logo.jpg" height="140" width="180" /> </center></div>
  </head>
  <body>
    
<form method="post" action="tienda1.html">
      <?php
        $resultado=$mysqli->query($query);
        if($resultado>=0){
          echo "<h1>Mayorista ".$nombre." , Su compra ha sido exitosa</h1>";
        }else{
          echo "<h1>Error al realizar su compra</h1>";
        }
      ?>
      <button type="submit" value="Aceptar">Aceptar</button>      
    </form>

       
  </div>
  </body>
  </html>