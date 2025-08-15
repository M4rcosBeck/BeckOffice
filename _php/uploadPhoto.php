<?php
    //CHAMA A CONEXÃO COM O BANCO DE DADOS
    include("connection.php");

    //RECEBE AS INFORMAÇÕES DO FORMULÁRIO
    $userID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $arquivo = $_FILES['profile-image'];

    $pasta = "_profiles/" . $userID . "/_photos/";
    $fileName = uniqid();
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $path = $pasta . $fileName . "." . $extensao;

    if(isset($arquivo)){
        if($arquivo['error']){
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
            // die("Falha ao enviar o arquivo!");
        }

        if($extensao != 'jpg' && $extensao != 'png' && $extensao != 'jpeg'){
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
            // die("O arquivo precisa estar na extensão .jpg ou .png");
        }
        
        if($arquivo['size'] > 2097152){
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
            // die("Arquivo excede o limite de 2mb.");
        }
        
        $arquivoAceito = move_uploaded_file($arquivo['tmp_name'], "../" . $path);
        if($arquivoAceito){
            try{
                //INSERE OS DADOS DA IMAGEM NO BANCO
                $stmt = $pdo->prepare("UPDATE usuario SET fotoPerfil = :fotoPerfil WHERE id = :id ");
                $stmt->bindParam(':fotoPerfil',$path);
                $stmt->bindParam(':id',$userID);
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
        }else{
            echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
            // die("Falha ao enviar o arquivo!");
        }
    }else{
        echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
        // die("Nenhum arquivo válido foi encontrado!");
    }
?>