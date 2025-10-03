<?php

require "CampoDaCalcio.php";

$title = "Crea Campo";

if(!empty($_POST)){
    $nome = $_POST["nome"];
    $spettatori = intval($_POST["spettatori"]);
    $url = $_POST["url"];

    $nuovoCampo = new CampoDaCalcio($nome, $spettatori, $url);

    //print($nuovoCampo);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=malko_calcetto", "root", "");
        echo "Connessione con DB";
    }catch (PDOException $e){
        die("Errore di connessione ".$e->getMessage());
    }

    try {
        $sql = "INSERT INTO campi (nome, spettatori, url) VALUES (:nome, :spettatori, :url)";
        $stmt = $pdo->prepare($sql);
        $stmt -> bindParam(':nome', $nome);
        $stmt -> bindParam(':spettatori', $spettatori);
        $stmt -> bindParam(':url', $url);
        $stmt -> execute();

        $lastID = $pdo->lastInsertId();
    }catch (PDOException $e){
        if($e->getCode() == 23000){
            echo "Errore nell'inserimento del campo";
        }
    }

}
?>



<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?>'></title>
    <style>
        form{
            width: fit-content;
        }

        .line{
            width: fit-content;
            height: 30px;
            display: flex;
            flex-direction: row;
            align-content: center;
            margin-bottom: 20px;
        }

        p{
            margin-right: 10px;
            width: 100px;
            height: 30px;
            display: flex;
            align-content: center;
        }

        input{
            width: 200px;
        }
    </style>
</head>
<body>
    <h1>CREA CAMPO</h1>
    <form action="" method="POST">
        <div class="line">
            <p>Nome:</p>
            <input type="text" name="nome">
        </div>

        <div class="line">
            <p>Spettatori:</p>
            <input type="int" name="spettatori" >
        </div>

        <div class="line">
            <p>Url:</p>
            <input type="text" name="url">
        </div>

        <div class="line">
            <input type="submit" value="INVIA">
        </div>


    </form>
</body>
</html>

<?php
