<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Escolha seu prêmio</title>
    </head>
    <body>
        <form action="index.php" method="GET">
            <h1>Escolha um número:</h1>
            <input type="radio" id="form_1" name="form" value="1">
            <label for="form_1">1</label> <br/>
            <input type="radio" id="form_2" name="form" value="2">
            <label for="form_2">2</label> <br/>
            <input type="radio" id="form_3" name="form" value="3">
            <label for="form_3">3</label> <br/>
            <input type="radio" id="form_4" name="form" value="4">
            <label for="form_4">4</label> <br/>
            <input type="radio" id="form_5" name="form" value="5">
            <label for="form_5">5</label> <br/>
            <input type="submit">
        </form>
    </body>
</html>
<?php
    if (isset($_GET["form"])){
        $premios = [
            "Não ganhou",
            "Um Danone",
            "Uma garafa termica",
            "Um aumento salarial",
            "Um Fusca",
            "Uma CLT nova"
        ];
        $premio = $_GET["form"];
        if (isset($premios[$premio])){
            echo "</br><h2>" . $premios[$premio] . "</h2><br/>";
        } else {
            echo "</br><h2>" . $premios[0] . "</h2><br/>";
        }
    }
?>
