<?php
    //COLETA AS INFORMAÇÕES
    $dataAula = $_POST['data'];
    $link = $_POST['link'];
    $status = $_POST['status'];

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
    $data[$newIndice]['aulas'][$newChave]['data'] = $dataAula;
    $data[$newIndice]['aulas'][$newChave]['link'] = $link;
    $data[$newIndice]['aulas'][$newChave]['status'] = $status;


    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado); // ESCREVE O JSON NO ARQUIVO
?>