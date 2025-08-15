<?php
    //COLETA AS INFORMAÇÕES
    $newTask = filter_input(INPUT_POST,'task-name',FILTER_SANITIZE_STRING);
    $newDate = filter_input(INPUT_POST,'task-date',FILTER_SANITIZE_STRING);
    $newLink = filter_input(INPUT_POST,'task-link',FILTER_SANITIZE_STRING);
    $newStatus = filter_input(INPUT_POST,'task-status',FILTER_SANITIZE_STRING);
    $newIndice = filter_input(INPUT_POST,'indice',FILTER_SANITIZE_NUMBER_INT);

    $newID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $newYear = filter_input(INPUT_POST,'year',FILTER_SANITIZE_STRING);
    $newSemestre = filter_input(INPUT_POST,'semestre',FILTER_SANITIZE_STRING);
    $newPeriodo = filter_input(INPUT_POST,'periodo',FILTER_SANITIZE_STRING);
    
    $file = "../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"; //PEGA O CAMINHO DO ARQUIVO
    $arquivo = file_get_contents("../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
    $data = json_decode($arquivo, true); //CONVERTE O JSON DE OBJETO PARA ARRAY

    // GRAVA AS INFORMAÇÕES NA VARIÁVEL
    $novaAtividade = array(
        "tarefa" => $newTask,
        "data" => $newDate,
        "link" => $newLink,
        "status" => $newStatus
    );

    $data[$newIndice]['atividades'][] = $novaAtividade;

    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);  //CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado);//ESCREVE O JSON NO ARQUIVO
    
    //RETORNA PARA A MAIN
    echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
?>