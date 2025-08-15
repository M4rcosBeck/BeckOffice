<?php
    //COLETA AS INFORMAÇÕES
    $av_nome = filter_input(INPUT_POST,'av_nome',FILTER_SANITIZE_STRING);
    $av_data = filter_input(INPUT_POST,'av_data',FILTER_SANITIZE_STRING);
    $av_obs = filter_input(INPUT_POST,'av_obs',FILTER_SANITIZE_STRING);
    $av_nota = filter_input(INPUT_POST,'av_nota',FILTER_SANITIZE_STRING);

    $userID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $currentYer = filter_input(INPUT_POST,'year',FILTER_SANITIZE_STRING);
    $currentSem = filter_input(INPUT_POST,'semestre',FILTER_SANITIZE_STRING);
    $currentPer = filter_input(INPUT_POST,'periodo',FILTER_SANITIZE_STRING);
    
    $index = filter_input(INPUT_POST,'indice',FILTER_SANITIZE_STRING);
    $chave = filter_input(INPUT_POST,'chave',FILTER_SANITIZE_STRING);
    
    //CONVERTE O INDICE RECEBIDO QUE É UMA STRING PARA UM INT
    $newIndice = intval(preg_replace('/[^0-9]+/', '', trim($index)));
    $newChave = intval(preg_replace('/[^0-9]+/', '', trim($chave)));

    $newNota = str_replace(',', '.', $av_nota);
    $newNota = floatval($newNota);
    
    $file = "../_profiles/" . $userID . "/classroom_" . $currentYer . "_" . $currentSem . "_" . $currentPer . ".json"; //PEGA O CAMINHO DO ARQUIVO
    $arquivo = file_get_contents($file); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
    $data = json_decode($arquivo, true); //CONVERTE O JSON DE OBJETO PARA ARRAY

    //ATUALIZA A ARRAY DO DIA DE AULA
    $data[$newIndice]['avaliacoes'][$newChave]['nome'] = $av_nome;
    $data[$newIndice]['avaliacoes'][$newChave]['data'] = $av_data;
    $data[$newIndice]['avaliacoes'][$newChave]['nota'] = $newNota;
    $data[$newIndice]['avaliacoes'][$newChave]['obs'] = $av_obs;

    $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // CRIA O JSON E FORMATA O ARQUIVO
    $arquivo = file_put_contents($file, $json_formatado); // ESCREVE O JSON NO ARQUIVO
?>