<?php

session_start();

if( isset($_SESSION['nome'])){
    $nome = $_SESSION['nome'];
    echo "<h1>oi $nome, bem vindo!";
}else{
    echo"<h1>que pena, voce nao esta logado!!!";
}
    
