
<?php

session_start();
//criaçao de uma sessao 

$_SESSION['nome'] = "Thiago oliveira";

header("location:pagina2.php");

