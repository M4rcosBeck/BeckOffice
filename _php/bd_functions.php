<?php

//RETORNA AS INFORMAÇÕES DO PROFESSOR DE CADA MATÉRIA ADICIONADA
function buscaProfessor($sigla, $turno){
    $aula_sigla = $sigla;
    $aula_turno = $turno;
    
    include('connection.php');

    try{
        $stmt = $pdo->prepare("SELECT u.id, u.nome, u.sobrenome, u.titulacao, u.email 
                                FROM leciona l
                                JOIN usuario u ON u.id = fk_id_usuario
                                JOIN disciplina d ON d.id = fk_id_disciplina
                                WHERE d.abreviatura = :jsonabreviatura AND l.turno = :jsonturno");
        $stmt->bindParam(':jsonabreviatura',$aula_sigla);
        $stmt->bindParam(':jsonturno',$aula_turno);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $info_prof = $stmt->fetch();
            $nomeProf = $info_prof['nome'];
            $sobrenomeProf = $info_prof['sobrenome'];
            $titulacaoProf = $info_prof['titulacao'];
            $emailProf = $info_prof['email'];
        }else{
            $nomeProf = 'Sem Professor';
            $titulacaoProf = '';
            $emailProf = 'Sem Email';
        }
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }

    return [$nomeProf, $titulacaoProf, $emailProf];
}

//RETORNA OS DIAS DA SEMANA DE CADA MATÉRIA ADICIONADA.
function retornaSemana($sigla, $turno){
    $aula_sigla = $sigla;
    $aula_turno = $turno;

    if($aula_turno == 'Manhã'){
        $min_hora = '06:00:00';
        $max_hora = '13:00:00';
    }else if($aula_turno == 'Tarde'){
        $min_hora = '13:00:00';
        $max_hora = '18:00:00';
    }else if($aula_turno == 'Noite'){
        $min_hora = '18:00:00';
        $max_hora = '23:00:00';
    }

    include('connection.php');

    try{
        $stmt = $pdo->prepare("SELECT DISTINCT h.semana 
                               FROM horario_disciplina h 
                               JOIN disciplina d ON h.fk_disciplina = d.id 
                               WHERE h.horario > :min_turno AND h.horario < :max_turno AND d.abreviatura = :aula_sigla");
        $stmt->bindParam(':aula_sigla',$aula_sigla);
        $stmt->bindParam(':min_turno',$min_hora);
        $stmt->bindParam(':max_turno',$max_hora);
        $stmt->execute();
        
        $arr_semanas = array();

        if($stmt->rowCount()){
            while($diasSemana = $stmt->fetch()){
                $arr_semanas[] = $diasSemana;
            }
        }
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null;
    }
    
    $pdo = null;
    return $arr_semanas;
}

?>