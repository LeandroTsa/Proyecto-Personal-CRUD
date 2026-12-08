<?php

$host = "db";
$dbname = "registrosP";
$user = "root";
$password = "root";
$port = 3306;

try{
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //echo "conexion exitosa...";

}catch(PDOException $e){
    die("error de conexion: ". $e->getMessage());
}
function datos($conn){
    $query = 'SELECT id, nombre, correo, fecha_creacion FROM usuarios';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}