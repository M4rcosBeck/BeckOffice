<?php

    include('bd_functions.php');

    //COLETA AS INFORMAÇÕES
    $newSigla = filter_input(INPUT_POST,'sig',FILTER_SANITIZE_STRING);
    $newMateria = filter_input(INPUT_POST,'mat',FILTER_SANITIZE_STRING);
    $newTurno = filter_input(INPUT_POST,'turno',FILTER_SANITIZE_STRING);
    $newLink = filter_input(INPUT_POST,'class',FILTER_SANITIZE_STRING);
    $newID = filter_input(INPUT_POST,'userID',FILTER_SANITIZE_STRING);
    $newYear = filter_input(INPUT_POST,'year',FILTER_SANITIZE_STRING);
    $newSemestre = filter_input(INPUT_POST,'semestre',FILTER_SANITIZE_STRING);
    $newPeriodo = filter_input(INPUT_POST,'periodo',FILTER_SANITIZE_STRING);

    if($newSigla == "" || $newMateria == "" || $newTurno == ""){
        echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
        echo "<script>alert('Existem campos necessários que não foram corretamente preenchidos.');</script>";
    }else{
        $file = "../_profiles/" . $newID . "/classroom_" . $newYear . "_" . $newSemestre . "_" . $newPeriodo . ".json"; //PEGA O CAMINHO DO ARQUIVO
        $arquivo = file_get_contents($file); //PEGA A INFORMAÇÃO CONTIDA DENTRO DO ARQUIVO
        $data = json_decode($arquivo); //CONVERTE O JSON DE OBJETO PARA ARRAY
    
        //COLETA OS DIAS DA SEMANA QUE TEM AULA DA MATÉRIA ADICIONADA, ACESSA AS CHAVES GERADAS PELO BD E EXPLODE PARA GERAR A STRING QUE VAI SER SALVA
        $newSemana = retornaSemana($newSigla, $newTurno);
        foreach ($newSemana as $pegaSemana) {
            $valor[] = $pegaSemana['semana']; // Acesso direto à chave 'semana'    
        }
    
        //VERIFICA SE O RETORNO DA FUNÇÃO NÃO ESTÁ VAZIO OU NULO, PARA EVITAR TENTAR INSERIR MATÉRIAS SEM DIA DA SEMANA
        if($valor != null || $valor != ""){
            $dA = implode(", ", $valor);
        }else{
            $dA = "";
        }
    
        // GRAVA AS INFORMAÇÕES NA VARIÁVEL
        $dados = array([
            'sigla' => $newSigla,
            'materia' => $newMateria,
            'turno' => $newTurno,
            'semana' => $dA,
            'link_classroom' => $newLink,
            'aulas' => [],
            'atividades' => [],
            'trabalhos' => [],
            'avaliacoes' => [],
            'media' => 0,
            'status' => ''
        ]);
    
    
        if(empty($data)){
            $data = $dados;
            $json_formatado = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);  //CRIA O JSON E FORMATA O ARQUIVO
        }else{
            $json_merge = array_merge($data,$dados); //CONCATENA AS INFORMAÇÕES DO PRIMEIRO ARQUIVO COM OS NOVOS DADOS
            $json_formatado = json_encode($json_merge, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);  //CRIA O JSON E FORMATA O ARQUIVO
        }
        
        $arquivo = file_put_contents($file, $json_formatado);//ESCREVE O JSON NO ARQUIVO
        
        //RETORNA PARA A MAIN
        echo "<script type='text/javascript'>javascript:history.go(-1)</script>";
    }
?>