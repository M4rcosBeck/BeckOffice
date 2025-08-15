<?php
    //COLETA AS INFORMAÇÕES
    $atividadeNome = $_POST['tarefa'];
    $atividadeData = $_POST['data'];
    $atividadeLink = $_POST['link'];
    $atividadeStatus = $_POST['status'];

    $userID = $_POST['userID'];
    $currentYer = $_POST['year'];
    $currentSem = $_POST['semestre'];
    $currentPer = $_POST['periodo'];
    
    $index = $_POST['indice'];
    $chave = $_POST['chave'];
    
    //CONVERTE O INDICE RECEBIDO QUE É UMA STRING PARA UM INT
    $newIndice = intval(preg_replace('/[^0-9]+/', '', trim($index)));
    $newChave = intval(preg_replace('/[^0-9]+/', '', trim($chave)));
    
    $file = "../_profiles/" . $userID . "/classroom_" . $currentYer . "_" . $currentSem . "_" . $currentPer . ".json"; //PEGA O CAMINHO DO ARQUIVO
    $arquivo = file_get_contents($file); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
    $data = json_decode($arquivo, true); //CONVERTE O JSON DE OBJETO PARA ARRAY

    //ATUALIZA A ARRAY DO DIA DE AULA
    $data[$newIndice]['atividades'][$newChave]['tarefa'] = $atividadeNome;
    $data[$newIndice]['atividades'][$newChave]['data'] = $atividadeData;
    $data[$newIndice]['atividades'][$newChave]['link'] = $atividadeLink;
    $data[$newIndice]['atividades'][$newChave]['status'] = $atividadeStatus;


    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado); // ESCREVE O JSON NO ARQUIVO
?>