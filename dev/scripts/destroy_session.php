<?php
session_start();

if(isset($_SESSION['admin'])){
    session_destroy();
    unset($_SESSION['admin']);
    unset($_SESSION['password']);
}
 echo "se cerro la sesion"."<br>";
 var_dump($_SESSION);

?>