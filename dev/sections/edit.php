<?php 
    require '../functions/db_fx.php';
    $datos = datos($conn);
    $id = (int) $_GET['id'];
    if(!isset($_GET['id']) || !is_numeric($_GET['id']) ){
        die("ID no encontrado");
    }
echo $id;
?>
<!DOCTYPE html>
<html lang="en">
<header>
    <?php require '../layouts/head.php' ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</header>
<body>
<main>
<form method="POST" action = "../functions/update_fx.php">

<h2> Editar datos </h2>

    <label for=""> Nombre </label>
<input type="text" name = "nombre" value= "<?php echo htmlspecialchars($datos[$id-1]['nombre'] ?? ''); ?>" >

<label for="">Correo</label>
<input type="mail" name = "correo" value= "<?php echo htmlspecialchars($datos[$id-1]['correo'] ?? '') ?>">

<button type = "submit" > editar </button>

<h3> <a href="../home.php">Volver</a></h3>
<input type="hidden" name="id" value="<?php echo htmlspecialchars($datos[$id-1]['id'] ?? '' ) ?>">
</form>
</main>

<?php include '../layouts/footer.php' ?>
</body>
</html>

