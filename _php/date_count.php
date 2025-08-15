<?php
    //CHAMA A CONEXÃO COM O BANCO DE DADOS
    include("_php/connection.php");

    /* CALENDÁRIO GREGORIANO */
    $meses = [NULL, 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $semanas = [NULL, 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado', 'domingo'];

    /* HOJE */
    $d1 = new DateTime('now', new DateTimeZone('America/Sao_Paulo'));
    $d1_a = $d1->format('Y');
    $d1_m = $d1->format('m');
    $d1_d = $d1->format('d');
    $d1_H = $d1->format('H');
    $d1_i = $d1->format('i');
    $d1_s = $d1->format('s');

    /* CÁLCULO DO TURNO */
    if($d1_H >= 0 && $d1_H <= 12){
        $d1_t = [1, '07:00:00', '07:45:00', '08:30:00', '09:30:00', '10:15:00', '11:00:00', '11:45:00'];
        $d1_T = [1, '07:00 às 07:45', '07:45 às 08:30', '08:30 às 09:15', '09:30 às 10:15', '10:15 às 11:00', '11:00 às 11:45', '11:45 às 12:30'];
    }else if($d1_H >= 13 && $d1_H <= 17){
        $d1_t = [2, '13:00:00', '13:45:00', '14:30:00', '15:30:00', '16:15:00', '17:00:00', NULL];
        $d1_T = [2, '13:00 às 13:45', '13:45 às 14:30', '14:30 às 15:15', '15:30 às 16:15', '16:15 às 17:00', '17:00 às 17:45', NULL];
    }else if($d1_H >= 18 && $d1_H <= 23){
        $d1_t = [3, '18:00:00', '18:45:00', '19:30:00', '20:30:00', '21:15:00', '22:00:00', NULL];
        $d1_T = [3, '18:00 às 18:45', '18:45 às 19:30', '19:30 às 20:15', '20:30 às 21:15', '21:15 às 22:00', '22:00 às 22:45', NULL];
    }

    /* CÁLCULO DO SEMESTRE */
    $calcSemestre = 0;
    if($d1_m >= 1 && $d1_m <= 6){
        $calcSemestre = 1;
    }else if($d1_m > 6 && $d1_m <= 12){
        $calcSemestre = 2;
    }


    /* BUSCA A DATA DA MATRÍCULA */
    try{
        $stmt = $pdo->prepare("SELECT * FROM cursando WHERE fk_id_usuario = :id");
        $stmt->bindParam(':id',$_SESSION['UID']);
        $stmt->execute();

        if($stmt->rowCount() == 1){
            $arr = $stmt->fetch();
            $_SESSION['UDATAMATRICULA'] = $arr['dataMatricula'];

            $d2 = new DateTime($_SESSION['UDATAMATRICULA']);           

            /* DIFERENÇA ENTRE HOJE E A DATA DA MATRÍCULA */
            $intervalo = $d1->diff($d2);
            $a = $intervalo->y;
            $m = $intervalo->m;
            $d = $intervalo->d;

            $periodo = $a * 2;

            if($m > 0 && $m <= 6){
                $periodo += 1;
            }else if($m > 6 && $m <= 12){
                $periodo += 2;
            }

            if($periodo == 0){
                $periodo = 1;
            }
        }else{
            $periodo = 1;
        }
    } catch (PDOException $e){
        $periodo = 1;
        $pdo = null; //ENCERRA A CONEXAO COM O BANCO DE DADOS.
        echo "<script type='text/javascript'>alert ('Não foi possível obter a período matriculado.')</script>";
    }


    /* BUSCA AS INFORMAÇÕES DO CALENDÁRIO */
    try{
        $stmt2 = $pdo->prepare("SELECT * FROM calendario WHERE ano = :ano AND semestre = :semestre");
        $stmt2->bindParam(':ano',$d1_a);
        $stmt2->bindParam(':semestre',$calcSemestre);
        $stmt2->execute();
    }catch(PDOException $e){
        throw new PDOException($e);
        $pdo = null; //ENCERRA A CONEXAO COM O BANCO DE DADOS.
    }

    $pdo = null; //ENCERRA A CONEXAO COM O BANCO DE DADOS.
?>