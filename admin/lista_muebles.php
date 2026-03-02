<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['usuario'])){
    header("Location: ../login.php");
    exit();
}

$resultado = $conexion->query("SELECT * FROM muebles");
?>

<h2>Panel de Muebles</h2>

<?php
if($_SESSION['rol']=="admin"){
    echo "<a href='crear_mueble.php'>➕ Agregar Mueble</a><br><br>";
}

while($mueble = $resultado->fetch_assoc()){
    echo "<h3>".$mueble['nombre']."</h3>";
    echo "<p>".$mueble['descripcion']."</p>";
    echo "<p>Precio: $".$mueble['precio']."</p>";

    if($_SESSION['rol']=="admin"){
        echo "<a href='editar_mueble.php?id=".$mueble['id']."'>✏ Editar</a> ";
        echo "<a href='eliminar_mueble.php?id=".$mueble['id']."'>🗑 Eliminar</a>";
    }

    echo "<hr>";
}
?>

<br>
<a href="../dashboard.php">Volver</a>