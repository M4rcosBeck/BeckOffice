<?php    
    include("connection.php");
    
    $confirm_email = $_POST['user'];
    $confirm_pass = $_POST['pass'];

    // CRIPTOGRAFIA DA SENHA DO USUÁRIO COM ARGON2
    include('argon2.php');
    $senha = '123';
    $senha2 = '$argon2i$v=19$m=131072,t=4,p=2$RTRmOXNUYlowSm52QjFFUA$7zeylva+hSQjtA0Sbum+hWRP7l3pPMuOCNMR57iIsL4';
    
    $hash = password_hash($senha, PASSWORD_ARGON2I, $options);

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = :email");
    $stmt->bindParam(':email',$confirm_email);
    $stmt->execute();

    if($stmt->rowCount() == 1){
        $compInfo = $stmt->fetch();

        if (password_verify($confirm_pass, $compInfo['senha'])){
            echo "Verificado! <br>";       
        }else{
            echo "Erro <br>";
        }

        if (password_verify($confirm_pass, $hash)){
            echo "Verificado! <br>";       
        }else{
            echo "Erro <br>";
        }

        if (password_verify($senha, $senha2)){
            echo "Verificado! <br>";       
        }else{
            echo "Erro <br>";
        }

        var_dump($compInfo['senha']);
        var_dump($hash);
        var_dump($senha2);

        if($senha2 == $compInfo['senha']){
            echo 'true';
        }
    }
?>