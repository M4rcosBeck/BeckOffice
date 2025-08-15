<?php    
    include("connection.php");
    include("argon2.php");
    
    $userID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $validate_pass = filter_input(INPUT_POST,'pass-atual',FILTER_SANITIZE_EMAIL);
    $new_pass = filter_input(INPUT_POST,'pass-novo',FILTER_SANITIZE_STRING);
    
    try {
        //Pega as informações do usuário
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE id = :id");
        $stmt->bindParam(':id',$userID);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $compInfo = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifica se a senha fornecida é válida
            if ($compInfo && password_verify($validate_pass, $compInfo['senha'])){
                
                // CRIPTOGRAFIA DA SENHA DO USUÁRIO COM ARGON2
                $hash = password_hash($new_pass, PASSWORD_ARGON2I, $options);

                //Atualiza a nova senha
                $stmt = $pdo->prepare("UPDATE usuario SET senha = :senha WHERE id = :id");
                $stmt->bindParam(':senha',$hash);
                $stmt->bindParam(':id',$userID);
                $stmt->execute();

                if($stmt->rowCount() == 1){
                    $pdo = null;
                    echo "<script type='text/javascript'>alert('Senha alterada com sucesso!')</script>";
                    echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
                    exit;
                }
            }else{
                $pdo = null;
                echo "<script type='text/javascript'>alert('Senha incorreta!')</script>";
                echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
                exit;
            }
        }
    }catch(PDOException $e){
        $pdo = null;
        echo "<script type='text/javascript'>alert ('Ocorreu um erro inesperado, por favor, contate um administrador!')</script>";
        echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
    }
?>