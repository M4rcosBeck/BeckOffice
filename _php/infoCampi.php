<?php
    include('connection.php');
    
    //RECEBE A AJAX DO INPUT SIGLA E FAZ A BUSCA NO BANCO PELOS CAMPIS QUE EXISTEM NA UNIVERSIDADE PASSADA PELO INPUT
    $newInput = $_POST['input'];
    
    try{
        $stmt = $pdo->prepare("SELECT DISTINCT campi FROM instituicao WHERE sigla = :sigla");
        $stmt->bindParam(':sigla', $newInput);
        $stmt->execute();

        if($stmt->rowCount()){
            $gCampi = array();

            while($getCampi = $stmt->fetch()){
                $gCampi[] = $getCampi; 
            }
        }else{
            $gCampi = "";
        }
        
        // Define o cabeçalho da resposta como JSON
        header('Content-Type: application/json');
        echo json_encode($gCampi);
        $pdo = null;
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }
?>