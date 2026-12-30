<?php

class Pessoa {
    //Métodos são declarados assim em poo (conceito parecido e sintaxe igual a function)
    function falar (){
        echo "Olá, sou um objeto\n";
    }
    
    function somar($x, $y){
        echo $x + $y;
    }
}

//Instanciando o objeto a fim de usar o método
$jose = new Pessoa;

//Sintaxe para chamar o método, nome do objeto, setinha (->) nome do método ();
$jose->falar();

//Instanciando um segundo objeto
$joao = new Pessoa();

$joao->somar(10,10);
echo "\n";

$jose->somar(60,7);
//Dois objetos diferentes que são da mesma classe usando o mesmo método com valores diferentes
