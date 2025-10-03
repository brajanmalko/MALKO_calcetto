<?php
$title = "Crea Campo";

if(!empty($_GET)){
    $nome = $_GET["nome"];
    $spettatori = intval($_GET["spettatori"]);
    $url = $_GET["url"];
    var_dump($nome, $spettatori, $url);
}
?>
