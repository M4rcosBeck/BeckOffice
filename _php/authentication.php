<?php
include('connection.php');

if(!isset($_SESSION['UID']) || empty($_SESSION['UID'])){
    if(!isset($_COOKIE['lembrar_login']) || empty($_COOKIE['lembrar_login'])){
        header('location:../index.php');
        exit();
    }else{
        list($uid, $token) = explode(':', $_COOKIE['lembrar_login']);
    
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE id= :id AND token = :token");
        $stmt->bindParam(':id', $uid);
        $stmt->bindParam(':token', $token);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $compInfo = $stmt->fetch();
            
            //autentica o usuário automaticamente
            $_SESSION['UID'] = $compInfo['id'];
            $_SESSION['UNAME'] = $compInfo['nome'];
            $_SESSION['ULASTNAME'] = $compInfo['sobrenome'];
            $_SESSION['UREGISTER'] = $compInfo['matricula'];
            $_SESSION['UTITULATION'] = $compInfo['titulacao'];
            $_SESSION['UPHOTO'] = $compInfo['fotoPerfil'];
            $_SESSION['UETIME'] = $compInfo['horasEstagio'];
            $_SESSION['UCTIME'] = $compInfo['horasComplementares'];
            $_SESSION['ULOGGEDIN'] = $compInfo['logado'];
        }else{
            setcookie("lembrar_login", "", time() - (86400 * 30), "/");
            session_destroy();
            $pdo = null;
            header("location:../index.php");
        }
        
        $pdo = null;
    }
}
?>