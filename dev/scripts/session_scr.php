<?php
require 'session.php';
if( (!empty($_SESSION['id']))){
   header("Location:../login.php");
    exit();
}

echo "Hola: ". htmlspecialchars($_SESSION['correo']);
?>