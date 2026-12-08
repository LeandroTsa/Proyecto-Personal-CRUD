<?php
$id = (int) $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
    require '../functions/db_fx.php';
      $query = "UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    if($stmt->execute([$nombre,$correo,$id])){
        header("Location: ../home.php");
        exit();
    }else{
        echo "Error al actualizar...";
    }