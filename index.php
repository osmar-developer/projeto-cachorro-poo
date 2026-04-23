<?php

include 'cachorro.php'; // chamando a classe cachorro

//instanciando objetos da classe cachorro

$cachorro1 = new Cachorro();
$cachorro2 = new Cachorro();

$cachorro1->nome = "Rex";
$cachorro1->idade = 3;

$cachorro2->nome = "Luna";
$cachorro2->idade = 5;

$cachorro1->latir();
echo "<br>";
$cachorro2->latir();
