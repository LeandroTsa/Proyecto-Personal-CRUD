<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../css/style.register.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../imgs/icons8-mate-16.png" type="image/png"> 
 
    <title>Registrar</title>
</head>
<body>
    <main>
    <div class="contenido-form">
    <form action = "../functions/validate_fx.php" method="post">

    <h2> Formulario de registro </h2>
        <label for="">Ingrese unicamente su nombre o apodo</label>
    <input type="text" name = "nombre">
    
    <label for="">Correo electronico</label>
    <input type="email" name="correo">

    <label for="">password</label>
    <input type="password" name="password">

    <label for="">confirmar password</label>
    <input type="password" name="confirmarPassword">
    <button type = "submit" > Registrarse </button>

    <h3> <a href="../index.php">Volver</a></h3>
    </form>
    </div>
    </main>
<footer>
    <?php include '../layouts/footer.php' ?>
</footer>

</body>
</html>