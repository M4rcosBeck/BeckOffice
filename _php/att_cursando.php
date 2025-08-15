<?php
    //CHAMA A CONEXÃO COM O BANCO DE DADOS
    include("connection.php");

    //RECEBE AS INFORMAÇÕES DO FORMULÁRIO
    $userID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $universidade = filter_input(INPUT_POST,'universidade',FILTER_SANITIZE_STRING);
    $curso = filter_input(INPUT_POST,'curso',FILTER_SANITIZE_STRING);
    $campi = filter_input(INPUT_POST,'campi',FILTER_SANITIZE_STRING);
    
    $dataMatricula = filter_input(INPUT_POST,'dataMatricula',FILTER_SANITIZE_STRING);
    $matricula = filter_input(INPUT_POST,'matricula',FILTER_SANITIZE_STRING);

    try{
        //INSERE OS DADOS DO CURSO NO BANCO
        $stmt = $pdo->prepare("INSERT INTO cursando (fk_id_usuario, cursa_instituicao, cursa_curso, campi, dataMatricula, matricula) VALUES (:usuario, :instituicao, :curso, :campi, :dataMatricula, :matricula)");
        $stmt->bindParam(':usuario',$userID);
        $stmt->bindParam(':instituicao',$universidade);
        $stmt->bindParam(':curso',$curso);
        $stmt->bindParam(':campi',$campi);
        $stmt->bindParam(':dataMatricula',$dataMatricula);
        $stmt->bindParam(':matricula',$matricula);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $pdo = null;
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
        }
        
    }catch(PDOException $e){
        //SE O USUÁRIO ENTRAR COM UMA MATRÍCULA REPETIDA, ENTRA NESSA EXCESSÃO. É NECESSÁRIO FAZER O TRATAMENTO DO ERRO.
        throw PDOException($e);
        $pdo = null;
    }
?>