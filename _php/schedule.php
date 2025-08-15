<?php
    include('connection.php');
    
    //VERIFICA SE EXISTE O ARQUIVO CLASSROOM, SE NÃO GERA OS VALORES PADRÕES.
    if(file_exists('_profiles/'. $_SESSION['UID'] .'/classroom_' . $d1_a . '_' . $calcSemestre . '_' . $periodo . '.json')){
        
        $arquivo = file_get_contents('_profiles/'. $_SESSION['UID'] .'/classroom_' . $d1_a . '_' . $calcSemestre . '_' . $periodo . '.json');
        $data = json_decode($arquivo);
        
        if(!empty($data)){
            foreach($data as $key => $value){
                $pegaMateria[] = $value->sigla;
                $contaTurno[] = $value->turno;
            }

            try{
                for($i=0; $i<count($pegaMateria); $i++){
                    if($contaTurno[$i] == 'Manhã'){
                        $min_hora = '06:00:00';
                        $max_hora = '13:00:00';
                    }else if($contaTurno[$i] == 'Tarde'){
                        $min_hora = '13:00:00';
                        $max_hora = '18:00:00';
                    }else if($contaTurno[$i] == 'Noite'){
                        $min_hora = '18:00:00';
                        $max_hora = '23:00:00';
                    }
    
                    $stmt = $pdo->prepare("SELECT h.id, d.abreviatura, d.nomeDisc, h.semana, h.horario, h.ano, h.semestre, h.comparecimento 
                                        FROM horario_disciplina h 
                                        JOIN disciplina d ON d.id = h.fk_disciplina 
                                        WHERE d.abreviatura = :abreviatura AND h.horario > :minHora AND h.horario < :maxHora AND h.ano = :ano AND h.semestre = :semestre");
                    
                    $stmt->bindParam(':abreviatura',$pegaMateria[$i]);
                    $stmt->bindParam(':minHora',$min_hora);
                    $stmt->bindParam(':maxHora',$max_hora);
                    $stmt->bindParam(':ano',$d1_a);
                    $stmt->bindParam(':semestre',$calcSemestre);
                    $stmt->execute();
    
                    if($stmt->rowCount()){
                        while($row = $stmt->fetch()){
                            $rows[] = $row;
                        }
                    }
                }
            }catch(PDOException $e){
                throw new PDOException($e);
                $pdo = null;
            }
    
            $pdo = null; //ENCERRA A CONEXAO COM O BANCO DE DADOS.
        }
    }
?>