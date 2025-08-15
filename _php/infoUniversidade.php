<?php
    include('connection.php');

    try{
        $stmt = $pdo->prepare("SELECT DISTINCT sigla FROM instituicao");
        $stmt->execute();

        if($stmt->rowCount()){
            while($getUni = $stmt->fetch()){
                $universidade[] = $getUni; 
            }
            
            $pdo = null;
        }else{
            $universidade = "";
            $pdo = null;
        }
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }
?>