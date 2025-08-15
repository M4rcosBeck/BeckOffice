<?php
    //RECEBE AS INFORMAÇÕES DO FORMULÁRIO
    $username = filter_input(INPUT_POST,'username',FILTER_SANITIZE_STRING);
    $lastname = filter_input(INPUT_POST,'lastname',FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
    $body = 'discente';
    $titulation = 'aluno';
    $userpw = filter_input(INPUT_POST,'user_pw',FILTER_SANITIZE_STRING);
    
    // CRIPTOGRAFIA DA SENHA DO USUÁRIO COM ARGON2 PASSWORD_ARGON2I
    include('argon2.php');
    $hash = password_hash($userpw, PASSWORD_ARGON2I, $options);
    
    //CHAMA A CONEXÃO COM O BANCO DE DADOS
    include("connection.php");
    
    //BUSCA SE O EMAIL JA ESTÁ CADASTRADO NO BANCO
    $stmt = $pdo->prepare("SELECT email FROM usuario WHERE email = :email");
    $stmt->bindParam(':email',$email);
    $stmt->execute();

    if($stmt->rowCount() == 0){
        //INSERE OS DADOS DO USUÁRIO NO BANCO
        $stmt = $pdo->prepare("INSERT INTO usuario (
            nome, sobrenome, email, corpo, titulacao, senha
        ) VALUES (    
            :username, :lastname, :email, :body, :titulation, :userpw
        )");
        $stmt->bindParam(':username',$username);
        $stmt->bindParam(':lastname',$lastname);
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
            header('Location: ../index.php');
        exit;
        }else{
            $pdo = null;
            echo "<script type='text/javascript'>alert ('Ocorreu um erro inesperado, por favor, contate um administrador!')</script>";
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
        }
    }else{
        header('Location: ../register.php?erro=email');
        exit;
    }
    
?>