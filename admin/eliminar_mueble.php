<?php
session_start();
include("../config/database.php");

if(isset($_SESSION['usuario']) && $_SESSION['rol']=="admin" && isset($_GET['id'])){
    $id = $_GET['id'];
    $conexion->query("DELETE FROM muebles WHERE id=$id");
}

header("Location: lista_muebles.php");
exit();
?>