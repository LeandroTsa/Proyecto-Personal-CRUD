<?php require './scripts/session_scr.php';
    require './functions/db_fx.php';


$query = 'SELECT id, nombre, correo, fecha_creacion FROM usuarios';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    #$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    #$jsonstmt = json_encode($result);
 
    if($stmt->rowCount() > 0){
        echo "<table class='table table-stripped'>";
        echo "<tr><th>Nombre</th><th>Correo</th><th>fecha de creacion </th><th> Opciones </th> </tr>";
        
       while($value = $stmt->fetch(PDO::FETCH_ASSOC)){
echo "<tr>";
echo "<td>" .$value['nombre']. "</td>";
echo "<td>" .$value['correo']. "</td>";
echo "<td>" .$value['fecha_creacion']. "</td>"; 
echo "<td><a href='../sections/edit.php?id=".$value["id"]."'>Editar</a> <a href='../sections/show.php?id=".$value["id"]."'> Mostrar </a> </td>"; 
echo "</tr>";
    }
    echo "</table>";
    }else{
        echo "sin resultados...";
    }
    
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <header>
    <?php include './layouts/head.php' ?>
    <link rel="stylesheet" href="../css/style.css">
    </header>
    <title>Sitio dinamico - Modularizacion</title>
</head>
<body>
<?php include './layouts/nav.php'; ?>
    <main>   
    <a href="https://www.contadorvisitasgratis.com" title="contador de visitas"><img src="https://counter11.optistats.ovh/private/contadorvisitasgratis.php?c=jh6lqp7h2urf6xfzmge9rjtk3bb3ruhp" border="0" title="contador de visitas" alt="contador de visitas"></a>   


</main>
    <?php include './layouts/footer.php' ?>
    </html>