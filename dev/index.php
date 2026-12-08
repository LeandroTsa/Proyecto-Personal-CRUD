<?php 

?>
<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
<header>
    <?php include './layouts/head.php' ?> 
</header>
<div class="registro_y_login">
    <h3 class="btnregistro"><a href="../sections/new.php">Registrarse</a></h3>
    <h3><a class="btnlogin" href="login.php">Logearse</a></h3>
    </div>
    <title>Tomate un mate</title>
</head>
<body>
    <script>
    $(function(){
    $(".escondermostrar").click(function(){
        $(".thisP").toggle(1000);
    });
    $(".btnregistro").mouseleave(function(){
        $(".btnregistro").animate(width:'250px');
    })
    $(".btnregistro").mouseenter(function(){
        $(".btnregistro").animate(width:'300px');
    })

});
</script>
    <h1>Pensamos, vivimos, tomamos y amamos al mate</h1>
    <br>

    <aside>
    <div class="div_imagen_mate">  
     <img src="./imgs/mate.jpg" alt="Mate Argentino" class="imagen_mate">
    </div>
        <p>Lo pensamos cuando elegimos la yerba, cuando calculamos la temperatura del agua o cuando
             intuimos que el mate ya está listo para cebar. Lo vivimos en la ronda, en la charla que se
              estira, en el silencio cómplice de un mate compartido. Lo tomamos amargo, dulce, con
               yuyos, lavado o recién cebado; en la plaza, en la oficina, en la ruta o en casa. Y lo
                amamos porque no es solo una infusión: es un ritual que nos reúne, una excusa para 
                quedarnos un rato más y una forma de decir "quedate, tomemos uno".

Este espacio nació de esa pasión. Acá vas a encontrar historias, consejos, recetas, mates, yerbas y todo 
lo que gira alrededor de la ronda. Porque para nosotros el mate no se explica: se comparte.</p>
    </aside>
    <!-- <p class="thisP">hola, si clickeas el boton, me voy</p>
    <button class="escondermostrar"> esconder texto P </button>
    <button class="fadeboton"> boton para fade </button>
-->
    <div class="img-jesus">
    </div>
    <?php include './layouts/footer.php'?>
</body>
</html>