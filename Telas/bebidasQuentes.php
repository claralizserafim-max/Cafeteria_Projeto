<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/quentes.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\quentes;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new quentes();//Adicionar na DAO
    $mensagem = "";
?>