<?php
    include('connection.php');

    try{
        $stmt = $pdo->prepare("SELECT i.id FROM instituicao i WHERE i.sigla = :sigla AND i.campi = :campi");
        $stmt->bindParam(':sigla',);
        $stmt->bindParam(':campi',);
        $stmt->execute();
        if($stmt->rowCount() == 1){
            $iInfo = $stmt->fetch();
            $iID = $iInfo['id'];
        }

        $stmt = $pdo->prepare("SELECT c.id FROM curso c WHERE c.nomeCurso = :nomeCurso");
        $stmt->bindParam(':nomeCurso',);
        $stmt->execute();
        if($stmt->rowCount() == 1){
            $cInfo = $stmt->fetch();
            $cID = $cInfo['id'];
        }
        
        $stmt = $pdo->prepare("SELECT u.nomeUsuario, u.matricula, i.nomeInst, i.sigla, h.nomeCurso, c.campi
                               FROM cursando c 
                               JOIN usuario u ON c.fk_id_usuario = u.id
                               JOIN instituicao i ON c.fk_id_instituicao = i.id
                               JOIN curso h ON c.fk_id_curso = h.id
                               WHERE c.fk_id_usuario = u.id AND u.id = :usuario");
        $stmt->bindParam(':usuario',$_SESSION['UID']);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $info = $stmt->fetch();
            $faculdade = $info['nomeInst'];
            $sigla = $info['sigla'];
            $curso = $info['nomeCurso'];
            $campi = $info['campi'];
            $matricula = $info['matricula'];

            $pdo = null;
        }else{
            $faculdade = "";
            $sigla = "";
            $curso = "";
            $matricula = "";
            
            $pdo = null;
        }
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }
?>