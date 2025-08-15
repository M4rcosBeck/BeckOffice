<?php
    //RECEBE AS INFORMAÇÕES DO FORMULÁRIO
    $username = filter_input(INPUT_POST,'username',FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
    $userlogin = filter_input(INPUT_POST,'userlogin',FILTER_SANITIZE_STRING);
    $body = 'discente';
    $titulation = 'aluno';
    $userpw = filter_input(INPUT_POST,'userpw',FILTER_SANITIZE_STRING);

    // CRIPTOGRAFIA DA SENHA DO USUÁRIO COM ARGON2
    include('argon2.php');
    $hash = password_hash($userpw, PASSWORD_ARGON2I, $options);

    //CHAMA A CONEXÃO COM O BANCO DE DADOS
    include("connection.php");

    //INSERE OS DADOS DO USUÁRIO NO BANCO
    $stmt = $pdo->prepare("INSERT INTO usuario (
        nomeUsuario, email, corpo, titulacao, senha
    ) VALUES (    
        :username, :email, :body, :titulation, :userpw
    )");
    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':body',$body);
    $stmt->bindParam(':titulation',$titulation);
    $stmt->bindParam(':userpw',$hash);
    $stmt->execute();

    if($stmt->rowCount() == 1){
        $pdo = null;
        //################################################################
        // CHAMA A CONFIRMAÇÃO ATRAVÉS DO EMAIL
        //################################################################
        echo "<script type='text/javascript'>javascript:history.go(-2)</script>";
    }else{
        $pdo = null;
        echo "<script type='text/javascript'>alert ('Ocorreu um erro inesperado, por favor, contate um administrador!')</script>";
        echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
    }
?>