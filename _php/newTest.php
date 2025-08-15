<?php
    //COLETA AS INFORMAÇÕES
    $newTest = filter_input(INPUT_POST,'test-name',FILTER_SANITIZE_STRING);
    $newDate = filter_input(INPUT_POST,'test-date',FILTER_SANITIZE_STRING);
    $newNota = filter_input(INPUT_POST,'test-nota',FILTER_SANITIZE_STRING);
    $newObs = filter_input(INPUT_POST,'test-obs',FILTER_SANITIZE_STRING);
    $newIndice = filter_input(INPUT_POST,'indice',FILTER_SANITIZE_NUMBER_INT);
    $newID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $newYear = filter_input(INPUT_POST,'year',FILTER_SANITIZE_STRING);
    $newSemestre = filter_input(INPUT_POST,'semestre',FILTER_SANITIZE_STRING);
    $newPeriodo = filter_input(INPUT_POST,'periodo',FILTER_SANITIZE_STRING);
    
    $newNota = str_replace(',', '.', $newNota);
    $newNota = floatval($newNota);
    
    $file = "../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"; //PEGA O CAMINHO DO ARQUIVO
    $arquivo = file_get_contents("../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
    $data = json_decode($arquivo, true); //CONVERTE O JSON DE OBJETO PARA ARRAY

    // GRAVA AS INFORMAÇÕES NA VARIÁVEL
    $novaAvaliacao = array(
        "nome" => $newTest,
        "data" => $newDate,
        "nota" => $newNota,
        "obs" => $newObs
    );

    $data[$newIndice]['avaliacoes'][] = $novaAvaliacao;

    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);  //CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado);//ESCREVE O JSON NO ARQUIVO
    
    //RETORNA PARA A MAIN
    echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
?>