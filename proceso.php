<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>proceso</title>
</head>
<body>
    <?php
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    if($edad >= 70){
        echo("<h1>bienvenido: $nombre </h1><br>");
        echo("<h2>con el correo: $correo </h2><br>");
        echo("<h3>con el telefono: $telefono </h3><br>");
        echo("<h4>con la direccion: $direccion </h4><br>");
        echo("<b>con la edad: $edad, <i>ya es de la tercera edad</i><b>");
    }elseif($edad >=40){
        echo("<h1>bienvenido: $nombre </h1><br>");
        echo("<h2>con el correo: $correo </h2><br>");
        echo("<h3>con el telefono: $telefono </h3><br>");
        echo("<h4>con la direccion: $direccion </h4><br>");
        echo("<b>con la edad: $edad, <i>ya es alguien mayor</i><b>");
    }elseif($edad >=18){
        echo("<h1>bienvenido: $nombre </h1><br>");
        echo("<h2>con el correo: $correo </h2><br>");
        echo("<h3>con el telefono: $telefono </h3><br>");
        echo("<h4>con la direccion: $direccion </h4><br>");
        echo("<b>con la edad: $edad, <i>ya es mayor</i><b>");
    }else{
        echo("<h1>bienvenido: $nombre </h1><br>");
        echo("<h2>con el correo: $correo </h2><br>");
        echo("<h3>con el telefono: $telefono </h3><br>");
        echo("<h4>con la direccion: $direccion </h4><br>");
        echo("<b>con la edad: $edad, <i>es un niño</i><b>");
    }
    ?>
</body>
</html>