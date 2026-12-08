<?php
require '../functions/db_fx.php';   

 $query="SELECT nombre, correo, fecha_creacion FROM usuarios;";
$stmt = $conn->prepare($query);
 $stmt->execute();
 $result = $stmt->fetchall(PDO::FETCH_ASSOC);
	$arrayjson = json_encode(['data' => $result]);
	echo $arrayjson;