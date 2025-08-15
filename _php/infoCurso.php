<?php
    include('connection.php');

    //RECEBE A AJAX DO INPUT SIGLA E FAZ A BUSCA NO BANCO PELOS CAMPIS QUE EXISTEM NA UNIVERSIDADE PASSADA PELO INPUT
    $selectSigla = $_POST['inputSigla'];
    $selectCampi = $_POST['inputCampi'];
    
    try{
        $stmt = $pdo->prepare("SELECT c.nomeCurso
                               FROM facursos f
                               JOIN curso c ON f.fk_id_temcurso = c.id
                               JOIN instituicao i ON f.fk_id_faculdade = i.id
                               WHERE i.sigla = :sigla AND i.campi = :campi");
        $stmt->bindParam(':sigla', $selectSigla);
        $stmt->bindParam(':campi', $selectCampi);
        $stmt->execute();

        if($stmt->rowCount()){
            $gCurso = array();

            while($getCurso = $stmt->fetch()){
                $gCurso[] = $getCurso; 
            }
        }else{
            $gCurso = "";
        }
        
        // Define o cabeçalho da resposta como JSON
        header('Content-Type: application/json');
        echo json_encode($gCurso);
        $pdo = null;
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }
?>