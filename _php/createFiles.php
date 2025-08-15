<?php
    $arquivoVazio = true;
    $file = "_profiles/" . $_SESSION['UID'] . "/classroom_" . $d1_a . "_" . $calcSemestre . "_" . $periodo . ".json"; //PEGA O CAMINHO DO ARQUIVO

    //CRIA A PASTA DO USUÁRIO NO SISTEMA
    if (!is_dir('_profiles/' . $_SESSION['UID'])) {
        mkdir('_profiles/' . $_SESSION['UID'], 0777, true);
        mkdir('_profiles/' . $_SESSION['UID'] . '/_photos', 0777, true);    
    }

    //VERIFICA ANTES SE O USUÁRIO CONFIGUROU A CONTA, SE SIM ELE CRIA O ARQUIVO JSON.
    if($faculdade != "" && $sigla != "" && $curso != "" && $matricula != "" && $_SESSION['UDATAMATRICULA'] != ""){
        if(!file_exists($file)){
            fopen($file, "w") or die("Não foi possível ler o arquivo!");
            $arquivoVazio = true;
        }else{
            $arquivoVazio = false;
        }
    }

    //VERIFICA SE O JSON EXISTE DENTRO DA PASTA DO USUÁRIO E SE ELE ESTÁ VAZIO.
    if(file_exists($file)){
        $size = filesize($file);
    
        if($size > 2){
            $abrir = fopen($file, "r") or die("Não foi possível ler o arquivo!");
            $ler = fread($abrir, $size);
            $arquivoVazio = false;
        }else{
            $arquivoVazio = true;
        }
    }
?>
