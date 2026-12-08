<?php
require '../functions/db_fx.php';  
session_start(); 

//$_SESSION["correo"] = "lean13590@gmail.com";
//$_SESSION["password"] = "1234567";

if(isset($_POST['btnlogin'])){

    $correo = $_POST['correo'];
  $contraseña =$_POST['contraseña'];  $contraseña =$_POST['contraseña'];

  $query = "SELECT id, correo, contraseña FROM usuarios WHERE
correo = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$correo]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && $user['contraseña'] === $contraseña ){
  $_SESSION['id'] =  $user['id'];
  $_SESSION['correo'] = $user['correo'];
  $_SESSION['password'] = $user['contraseña'];

  header("Location:../home.php");
  exit();
}else{
  header("Location:../login.php");
  exit();
}


    $query = "SELECT id, correo, contraseña FROM usuarios WHERE
correo = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$correo]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && $user['contraseña'] === $contraseña ){
    $_SESSION['id'] =  $user['id'];
    $_SESSION['correo'] = $user['correo'];
    $_SESSION['password'] = $user['contraseña'];

    header("Location:../home.php");
    exit();
}else{
    header("Location:../login.php");
    exit();
}
}

/*$stmt2 = 'SELECT correo, contraseña FROM usuarios';
 foreach($conn->query($stmt2) as $row){   
print "correo: ". $row['correo']." ";
print "contraseña: ". $row['contraseña']."<br>";
}
*/