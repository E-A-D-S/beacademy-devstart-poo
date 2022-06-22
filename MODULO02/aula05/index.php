<?php

include 'Usuario.php';
include 'Cliente.php';
include 'Gestor.php';
include 'GestorGeral.php';
include 'Validar.php';

$c1 = new Cliente('exemplo@exemplo.com', 'SUA_SENHA_AQUI'); //construtor do usuario
$c1-> setNome('EDUARDO');
$c1-> setDataCadastro('01/01/2019');

$cpf = "123456789";

Validar::validarCpf($cpf);

$cpf->setCpf($cpf);

$g1 = new Gestor('exemplo@exemplo.com', '123456',6000);//construtor do gestor
$g1->setNome('Marcos');

$gg1 = new GestorGeral('exemplo@exemplo.com','351039' , 9000);

//$us = new Usuario('exemplo@exemplo.com', '102899');
var_dump($c1);
var_dump($g1);
var_dump($gg1);
