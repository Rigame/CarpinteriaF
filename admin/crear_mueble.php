<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="admin"){
    header("Location: ../login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $conexion->query("INSERT INTO muebles(nombre,descripcion,precio) 
                      VALUES('$nombre','$descripcion','$precio')");

    header("Location: lista_muebles.php");
    exit();
}
?>

<h2>Agregar Mueble</h2>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea><br><br>
    <input type="number" name="precio" placeholder="Precio"><br><br>
    <button type="submit">Guardar</button>
</form>

<br>
<a href="lista_muebles.php">Volver</a>