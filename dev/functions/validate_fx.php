<?php

require 'db_fx.php';

$data = [];
$errors = [];

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contraseña = $_POST['password'];

if( (isset($nombre)) && (!empty(trim($nombre) ?? '')) ) {
    if( (preg_match('/^[A-Za-z ]+$/', $nombre)) 
    && (strlen($nombre) >=4)
    && (strlen($nombre)<=30)){
      $nombresinespacio = trim($nombre);
    array_push($data, $nombresinespacio);
    echo "nombre correcto";
    }else{
    echo "el nombre debe contener mas de 3 letras y menos de 31 letras...";
  }
}else{
    echo "nombre no valido...";
    array_push($errors, "error");
}

if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "El formato del correo es válido.";
    array_push($data,  $correo);
} else {
    echo "El formato del correo es inválido.";
    array_push($errors, "error");
}

if( isset($contraseña) && (!empty(trim($contraseña) ?? '')) ){
    if( (preg_match('/^[A-Za-z ]+$/', $contraseña)) 
    && (strlen($contraseña) >4)
    && (strlen($contraseña) <=20)){
        $contraseñasinespacio = trim($contraseña);
        echo "contraseña valida.";
        array_push($data, $contraseñasinespacio);
    }else{
        echo "la contraseña debe contener entre 4 y 20 caracteres...";
        array_push($errors, "error");
    }
}else{
    echo "el campo esta vacio. ";
    array_push($errors, "campo vacio");
}
$contador = count($errors);
if($contador>0){
 echo "hubo un fallo en el registro...";
}else{

//faltan mejorar mensajes de error;
//Se necesita controlar la seguridad. Hasheo de contraseña y
// prevencion a inyecciones...;

    $sql = "INSERT INTO usuarios(nombre,correo,contraseña)
    VALUES ('$nombresinespacio','$correo','$contraseñasinespacio')";

function execute(PDO $conn, $sql){
$afectado = $conn->exec($sql);
if($afectado ===false){
    $err = $conn->errorInfo();
if($err[0] === '00000' || $err[0] === '01000'){
return true;
header("Location:../home.php");
exit();
}
}
return $afectado;
}

$resultado = execute($conn, $sql);

    echo "Registro realizado con exito.";
}


