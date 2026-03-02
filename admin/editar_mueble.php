<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['usuario']) || $_SESSION['rol']!="admin"){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: lista_muebles.php");
    exit();
}

$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $conexion->query("UPDATE muebles 
                      SET nombre='$nombre',
                          descripcion='$descripcion',
                          precio='$precio'
                      WHERE id=$id");

    header("Location: lista_muebles.php");
    exit();
}

$mueble = $conexion->query("SELECT * FROM muebles WHERE id=$id")->fetch_assoc();
?>

<h2>Editar Mueble</h2>

<form method="POST">
    <input type="text" name="nombre" value="<?php echo $mueble['nombre']; ?>" required><br><br>
    <textarea name="descripcion"><?php echo $mueble['descripcion']; ?></textarea><br><br>
    <input type="number" name="precio" value="<?php echo $mueble['precio']; ?>"><br><br>
    <button type="submit">Actualizar</button>
</form>

<br>
<a href="lista_muebles.php">Volver</a>