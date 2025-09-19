<?php
class Aluno{
    private $id;
    private $nome;
    private $rm;
    private $cpf;    
    private $pdo;

    public function __construct(){
        $dns    = "mysql:dbname=usuarioEimpwiii;host=localhost"; 
        $dbUser = "root";
        $dbPass = "";
        
        try {
            $this->pdo = new PDO($dns, $dbUser, $dbPass);           
            return true;
        } catch (\Throwable $th) {           
            return false;
        }   
    }

    public function getRm(){
        return $this->rm;
    }
    public function getNome(){
        return $this->nome;
    }
    public function getEmail(){
        return $this->email;
    }
    public function getCpf(){
        return $this->cpf;
    }

    public function setRm($rm){
        $this-> rm = $rm;
    }

    public function setNome($nome){
        $this-> nome = $nome;
    }
    public function setEmail($email){
        $this-> email = $email;
    }
    public function setCpf($cpf){
        $this-> cpf = $cpf;
    }

    $sql-> bindValue("")


    

    public function cadastrar($rm, $nome, $email, $cpf){
        //primeiro passo: criar a consulta sql
        $sql = "INSERT INTO a luno SET nome = :n, email = :e, rm = :r, cpf = c";
        
        //segundo passo: passar a consulta para o metdo prepare do PDO
        $stmt = $this->pdo->prepare($sql);

        //terceiro passo: para cada apelido, passar o valor correspondente
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":s", $senha);

        //quarto passo: executar o comando
        return $stmt->execute();
    }

}