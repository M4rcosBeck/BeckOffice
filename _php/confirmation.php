<?php    
    include("connection.php");

    session_set_cookie_params(0);
    if(!isset($_SESSION)){
        session_start();
    }
    
    function error(){
        $pdo = null;
        header('Location: ../index.php?erro=notFound');
        exit;
    }
    
    $confirm_email = filter_input(INPUT_POST,'user',FILTER_SANITIZE_EMAIL);
    $confirm_pass = filter_input(INPUT_POST,'pass',FILTER_SANITIZE_STRING);
    $lembrar_login = !empty($_POST['lembrar_login']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = :email");
        $stmt->bindParam(':email',$confirm_email);
        $stmt->execute();

        if($stmt->rowCount() > 0){
            $compInfo = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifica se a senha fornecida é válida
            if ($compInfo && password_verify($confirm_pass, $compInfo['senha'])){
            // if ($compInfo){
                $_SESSION['UID'] = $compInfo['id'];
                $_SESSION['UNAME'] = $compInfo['nome'];
                $_SESSION['ULASTNAME'] = $compInfo['sobrenome'];
                $_SESSION['UREGISTER'] = $compInfo['matricula'];
                $_SESSION['UTITULATION'] = $compInfo['titulacao'];
                $_SESSION['UPHOTO'] = $compInfo['fotoPerfil'];
                $_SESSION['UETIME'] = $compInfo['horasEstagio'];
                $_SESSION['UCTIME'] = $compInfo['horasComplementares'];
                
                //Verifica se o campo 'Lembrar-me' foi selecionado e gera um token aleatório para autenticação posterior.
                $token = "";
                if($lembrar_login == true){
                    $token = bin2hex(random_bytes(16));
                    setcookie("lembrar_login", $_SESSION['UID']. ':' . $token, time() + (86400 * 30), "/"); //hora atual + 86400 segundos (=1dia) * 30 dias

                    //Atualiza o status do usuário no banco de dados e grava o token.
                    $stmt2 = $pdo->prepare("UPDATE usuario SET logado = true, token = :token WHERE id = :id");
                    $stmt2->bindParam(':id',$_SESSION['UID']);
                    $stmt2->bindParam(':token',$token);
                    $stmt2->execute();    
                }else{
                    //Atualiza o status do usuário no banco de dados
                    $stmt2 = $pdo->prepare("UPDATE usuario SET logado = true WHERE id = :id");
                    $stmt2->bindParam(':id',$_SESSION['UID']);
                    $stmt2->execute();
                }
                
                if($stmt2->rowCount() == 1){
                    //Esse ULOGGEDIN servirá para um possível chat online. 
                    $stmt2 = $pdo->prepare("SELECT * FROM usuario WHERE id = :id");
                    $stmt2->bindParam(':id',$_SESSION['UID']);
                    $stmt2->execute();
                    
                    if($stmt2->rowCount() == 1){
                        $compInfo = $stmt2->fetch();
                        $_SESSION['ULOGGEDIN'] = $compInfo['logado'];
                        $pdo = null;
                                        
                        header("location: ../main.php");
                    }else{
                        error();
                    }
                }else{
                    error();
                }
            }else{
                error();
            }
        } else {
            error();
        }
    } catch (PDOException $e){
        error();
    }
?>