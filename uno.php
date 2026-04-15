<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <h1>Datos personales:</h1>
    <form action="dos.php" method="post">
    Nombre: <input type="text" name="nombre"><br>
    Sexo: Mujer<input type="radio" name="sexo" value="mujer" CHECKED> 
          Hombre<input type="radio" name="sexo" value="hombre">
          Otro<input type="radio" name="sexo" value="otro"><br><br>
    Gustos: Cine <input type="checkbox" name="gustos[]" value="cine"> 
            Futbol <input type="checkbox" name="gustos[]" value="futbol">
            Lectura <input type="checkbox" name="gustos[]" value="lectura">
            Naturaleza <input type="checkbox" name="gustos[]" value="naturaleza"><br><br>
    Sube tu foto: <input type="file" name="fichero">   
    <input type="hidden" name="oculto" value="12345"><br>
    Password: <input type="password" name="pass"><br>
    Ciudad: 
        <select name="ciudad">
            <option value="Barcelona">Barcelona</option>
            <option value="Madrid">Madrid</option>
            <option value="Sevilla" selected>Sevilla</option>
            <option value="Valencia">Valencia</option>          
        </select><br>
    Idiomas: 
        <select multiple size=2 name="idiomas[]">
            <option value="ingles">ingles</option>   
            <option value="frances">frances</option>
            <option value="aleman">aleman</option>
            <option value="italiano">italiano</option>
        </select><br>   
    Comentario:
    Dime tu opinion de la web:<textarea name="opinion" cols=60 rows=10> </textarea>

    <input type="submit" value="Enviar">
    </form>  
</body>
</html>  
    