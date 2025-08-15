<?php
    if(!isset($SESSION)){
        session_start();
    }
    $myID = $_SESSION['UID'];

    //ABRE A CONEXÃO COM O BANCO DE DADOS
    include("connection.php");

    try{
        $stmt = $pdo->prepare("UPDATE usuario SET logado = false, token = NULL WHERE id = :id");
        $stmt->bindParam(':id',$_SESSION['UID']);
        $stmt->execute();
        
        if($stmt->rowCount() == 1){
            setcookie("lembrar_login", "", time() - (86400 * 30), "/");
            session_destroy();
            $pdo = null;
            header("location:../index.php");
        }
    } catch (PDOException $e){
        $pdo = null;
        echo "<script type='text/javascript'>alert('Não foi possível efetuar o logout, por favor tente novamente!')</script>";
		echo "<script type='text/javascript'>history.go(-1)</script>";
    }
?>