<!DOCTYPE html>

<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fluxograma - Exercício 03</title>
</head>

<body>
    <h1>Exercício 03</h1>
    <form action="" method="post">

        <label for="num1">Valor: </label>
        <input type="number" name="num1" required><br><br>

       

        <input type="submit" value="Resultado:">



    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $num1 = $_POST["num1"];
      

        $soma= $num1 + $num1*0.2;

        echo "<h2>$num1 com acréscimo de 20% é: $soma </h2>";
       

    }
    ?>

</body>

</html>