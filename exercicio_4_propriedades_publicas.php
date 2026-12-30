<?php
 
 class Carro{
     public $rodas = 4; //Propriedade pública
     public $aro = 20;
     public $cor = "preto";
 }
 
 $celta = new Carro;
 
 echo $celta->aro;
 echo "\n";
 echo $celta->rodas;
 
 $celta->cor = "Azul"; //Mudando o valor da Propriedade cor
 echo "\n";
 echo $celta->cor;