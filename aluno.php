<?php

require 'Aluno.class.php';
$aluno = new Aluno();

$con = $aluno->conectar()

if($con){
    $al = $aluno ->consulta("thiago@gmail.com")
    if( !al) {
        
    }
    $aluno->Cadastrar(4368, "thiago", "thiago@gmail.com" 111.000.444.74 )
}else{
    echo"<script>alert('Sem conecao com o banco de dados. tente mais tarde!')</script>"
}