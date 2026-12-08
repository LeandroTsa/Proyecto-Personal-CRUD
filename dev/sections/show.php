<?php
require '../functions/db_fx.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id']) ){
    die("ID no encontrado");
}
$id = (int) $_GET['id'];

$query = "SELECT nombre AS 'Nombre' ,correo AS 'Correo', fecha_creacion AS 'Fecha' FROM usuarios WHERE id= ?";

$stmt = $conn->prepare($query);
$stmt->execute([$id]);
$result = $stmt->fetch();

echo $result['Nombre'];
echo "<br>";
echo $result['Correo'];
echo "<br>";
echo $result['Fecha'];


?>