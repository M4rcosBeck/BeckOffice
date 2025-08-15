<?php
    include('connection.php');

    try{
        $stmt = $pdo->prepare("SELECT u.id, c.matricula, i.sigla, i.nomeInst, i.campi, h.nomeCurso
                               FROM cursando c
                               JOIN usuario u
                               JOIN instituicao i
                               JOIN curso h
                               WHERE c.fk_id_usuario = u.id AND c.fk_id_usuario = :usuario AND c.cursa_instituicao = i.sigla AND c.cursa_curso = h.nomeCurso AND c.campi = i.campi");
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