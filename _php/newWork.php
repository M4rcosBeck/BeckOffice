<?php
    //COLETA AS INFORMAÇÕES
    $newWork = filter_input(INPUT_POST,'work-name',FILTER_SANITIZE_STRING);
    $newDate = filter_input(INPUT_POST,'work-date',FILTER_SANITIZE_STRING);
    $newGroup = filter_input(INPUT_POST,'work-group',FILTER_SANITIZE_STRING);
    $newStatus = filter_input(INPUT_POST,'work-status',FILTER_SANITIZE_STRING);
    $newIndice = filter_input(INPUT_POST,'indice',FILTER_SANITIZE_NUMBER_INT);

    $newID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $newYear = filter_input(INPUT_POST,'year',FILTER_SANITIZE_STRING);
    $newSemestre = filter_input(INPUT_POST,'semestre',FILTER_SANITIZE_STRING);
    $newPeriodo = filter_input(INPUT_POST,'periodo',FILTER_SANITIZE_STRING);
    
    $file = "../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"; //PEGA O CAMINHO DO ARQUIVO
    $arquivo = file_get_contents("../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
    $data = json_decode($arquivo, true); //CONVERTE O JSON DE OBJETO PARA ARRAY

    // GRAVA AS INFORMAÇÕES NA VARIÁVEL
    $novoTrabalho = array(
        "tema" => $newWork,
        "data" => $newDate,
        "grupo" => $newGroup,
        "status" => $newStatus
    );

    $data[$newIndice]['trabalhos'][] = $novoTrabalho;

    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);  //CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado);//ESCREVE O JSON NO ARQUIVO
    
    //RETORNA PARA A MAIN
    echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
?>