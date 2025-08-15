<?php 
    if(!isset($SESSION)){
        session_start();
    }
    include("connection.php");
    
    try {
        $stmt = $pdo->prepare("SELECT fotoPerfil FROM usuario WHERE id = :id");
        $stmt->bindParam(':id',$_POST['userID']);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $compInfo = $stmt->fetch();

            if ($compInfo){
                $_SESSION['UPHOTO'] = $compInfo['fotoPerfil'];                                        
                $pdo = null;

                // Define o cabeçalho da resposta como JSON
                header('Content-Type: application/json');
                echo json_encode($_SESSION['UPHOTO']);
            }
        }
    } catch (PDOException $e){
        error();
    }

    $pdo = null;    
?>