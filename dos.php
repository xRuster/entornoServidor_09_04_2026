
<?php
    $nombre = $_REQUEST['nombre'];
    $sexo = $_REQUEST['sexo'];
    $gustos = $_REQUEST['gustos'];
    $oculto = $_REQUEST['oculto'];
    $password = $_REQUEST['pass'];
    $ciudad = $_REQUEST['ciudad'];
    $idiomas = $_REQUEST['idiomas'];
    $opinion = $_REQUEST['opinion'];
    
    echo "El nombre es $nombre<br>";
    echo "El sexo es $sexo<br>";

    foreach ($gustos as $g)
    {
        echo "Los gustos son: $g<br>\n";
    }
    echo "la foto es $fichero<br>";
    echo "Lo que va oculto es $oculto <br>";
    echo "Tu clave es $pass<br>";
    echo "La ciudad donde vives es $ciudad<br>";

    foreach($idiomas as $i){
        echo "Los idiomas que hablo son: $i<br>";
    }
    echo "Mi opinion es $opinion";
?>    
