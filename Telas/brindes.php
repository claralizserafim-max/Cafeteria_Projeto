<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/freebies.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\freebies;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new freebies();//Adicionar na DAO
    $mensagem = "";
?>