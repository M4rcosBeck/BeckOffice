<?php
    if(!isset($SESSION)){
        session_start();
    }
    
    include("_php/authentication.php"); //FAZ A AUTENTICAÇÃO DO USUÁRIO EM CASO DE UMA SESSÃO ATIVA.
    include ("_php/date_count.php"); //FAZ OS CÁLCULOS DE DATA/HORA E PERÍODO.
    include("_php/schedule.php"); //COLETA AS INFORMAÇÕES DO CALENDÁRIO ACADÊMICO NO BANCO DE DADOS.
    include("_php/infoUser.php"); //COLETA AS INFORMAÇÕES DE SIGLA/FACULDADE/CURSO DO USUÁRIO NO BANDO DE DADOS.
    include("_php/bd_functions.php"); //COLETA AS INFORMAÇÕES DO PROFESSOR DE CADA MATÉRIA.
    include("_php/infoUniversidade.php"); //COLETA TODAS AS UNIVERSIDADES DO BANCO PARA PREENCHER O SELECT.
    include("_php/createFiles.php"); //CRIA A PASTA DO USUÁRIO E O ARQUIVO JSON QUANDO O USUÁRIO TERMINAR A CONFIGURAÇÃO.
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Marcos Beck">
    <meta name="description" content="Sala de aula virtual e acadêmica para alunos, professores e instituições">
    <meta name="keywords" content="beckoffice, sala de aula, classroom, instituição, professor, aluno, rede social, faculdade, instituição acadêmica">
    <link rel="stylesheet" href="_css/normalize.css">
    <link rel="stylesheet" href="_css/main_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/svg+xml" href="_images/favicon-brain-solid.svg" />
    <script defer type="text/javascript" src="_functions/main_functions.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>
        <?php
            echo $_SESSION['UNAME'] . "&nbsp;" . $_SESSION['ULASTNAME'] . " | BeckOffice"; //NOME DO USUÁRIO JUNTO DO TÍTULO DA PÁGINA
        ?>    
    </title>
</head>
<body>
    <header class="masterContainer header_container">
        <nav class="header-nav">
            <ul>
                <li>
                    <i class="fa-sharp fa-solid fa-envelope"></i>
                    <label class="menu-link">
                        <a href="https://mail.google.com/" target="_blank">&nbsp;E-mail Institucional</a>
                    </label>
                </li>
                <li>
                    <i class="fa-sharp fa-solid fa-address-card"></i>
                    <label class="menu-link">
                        <a href="https://200.20.95.18:18443/seiAcademico/index.xhtml" target="_blank">&nbsp;Sistema Acadêmico</a>
                    </label>
                </li>
                <li>
                    <i class="fa-sharp fa-solid fa-file"></i>
                    <label class="menu-link">
                        <a href="https://www.faeterj-petropolis.edu.br/_files/ugd/004bc3_7a674fa526cf431aae05ffc2bd1c51f9.pdf" target="_blank">&nbsp;Manual do Aluno</a>
                    </label>
                </li>
                <li onClick="modalConfig()">
                    <i class="fa-sharp fa-solid fa-gear"></i>
                    <label class="menu-link">&nbsp;Configuração</label>
                </li>
                <li>
                    <i class="fa-sharp fa-solid fa-right-from-bracket"></i>
                    <label onClick='logoutAccount()' class="menu-link">&nbsp;Sair</label>
                </li>
            </ul>
        </nav>
    </header>
    
    <main class="main_container">
        <div class="main_content">
            <section class="main_contentItem">
                <div class="masterContainer profile_gridContainer">
                    <div class="profile_gridItem">
                        <div class="photoPic">
                            <span name="<?php echo $_SESSION['UID'] ?>" id="photoProfile" hidden></span>
                            <span name="<?php echo $_SESSION['UPHOTO'] ?>" id="userPhoto" hidden></span>
                            <?php 
                                if($_SESSION['UPHOTO'] == "" || $_SESSION['UPHOTO'] == null){
                                    echo "<i class='fa-sharp fa-solid fa-user-graduate photoProfile'></i>";
                                }else{
                                    echo "<img src='" . $_SESSION['UPHOTO'] . "' alt='". $_SESSION['UNAME'] ."' class='photoProfile' />";
                                }
                            ?>
                            <i class="fa-solid fa-camera uploadPic" onClick='modalUploadPhoto()'></i>
                        </div>
                    </div>
                    <div class="profile_gridItem">
                        <h1><?php echo $_SESSION['UNAME'] . "&nbsp;" . $_SESSION['ULASTNAME']; //NOME DO USUÁRIO ?></h1>
                        <?php 
                            if($sigla != "" || $faculdade != ""){
                                echo "<label class='iconpad'><i class='fa-sharp fa-solid fa-school-flag' title='Universidade'></i>&nbsp;<abbr title='" . $faculdade . "'>" . $sigla . "</abbr>" . (($campi == "")? "" : " - Campi " . $campi) . "</label>"; //FACULDADE SENDO CURSADA 
                                echo "<label class='iconpad'><i class='fa-sharp fa-solid fa-graduation-cap' title='Curso'></i> " . $curso . "</label>"; //CURSO MATRICULADO
                                echo "<label class='iconpad'><i class='fa-solid fa-address-card' title='Matrícula'></i> " . $matricula . "</label>"; //CURSO MATRICULADO
                            }
                        ?>
                        <label><?php echo "<label class='iconpad'><i class='fa-sharp fa-solid fa-book-bookmark' title='Período'></i> " . $periodo . "º período</label>"; //PERÍODO CURSANDO ?></label>
                    </div>
                </div>
            </section>
            
            <!-- QUADRO DO HORÁRIO -->
            <section class="main_contentItem">   
                <div class="masterContainer schedule_gridContainer">            
                    <div class="schedule_gridItem"><i class="fa-sharp fa-solid fa-calendar-week icoCalendar"></i></div>
                    <div class="schedule_gridItem"><abbr title="Segunda-Feira"><label class='semana'>Seg</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Terça-Feira"><label class='semana'>Ter</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Quarta-Feira"><label class='semana'>Qua</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Quinta-Feira"><label class='semana'>Qui</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Sexta-Feira"><label class='semana'>Sex</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Sábado"><label class='semana'>Sab</label></abbr></div>
                    <div class="schedule_gridItem"><abbr title="Domingo"><label class='semana'>Dom</label></abbr></div>

                    <!-- CONSTRÓI A GRADE DE HORÁRIOS DA SEMANA -->
                    <?php
                        for($i=1 ; $i <= 7 ; $i++){
                            echo "<div class='schedule_gridItem'><abbr title=''>" . $d1_T[$i] . "</abbr></div>";
                            
                            if($arquivoVazio == false){
                                for($j=1 ; $j <=7; $j++){
                                    echo "<div class='schedule_gridItem'>";
                                    foreach($rows as $row){
                                        if($row['semana'] == $semanas[$j] && $row['horario'] == $d1_t[$i]){ 
                                            echo "<abbr title='" . $row['nomeDisc'] . "'>" . $row['abreviatura'] . "</abbr>";
                                        }
                                    }
                                    echo "</div>";
                                }
                            }else{
                                for($j=0 ; $j <=6; $j++){
                                    echo "<div class='schedule_gridItem'><abbr title=''></abbr></div>";
                                }
                            }
                        }
                    ?>                
                </div>
            </section>
            
            <!-- CALENDÁRIO DA EMENTA ACADEMICA -->
            <section class="main_contentItem">
                <div class="masterContainer masterCalendar">
                    <a class="btn-calendar">
                        <img src="_images/faeterj-logo.png" alt="" class="calendarLogo">
                        <label>Calendário <?php echo $d1_a . "." . $calcSemestre; ?></label>
                        <i class='fas fa-angle-right dropdown'></i>
                    </a>

                    <div class="masterContainer calendar_gridContainer">
                        <div class="calendar_gridItem"></div>
                        <!-- Enquanto houver linhas na array, escreve o calendário -->
                        <?php
                            if($stmt2->rowCount()){
                                /* CALCULA O LIMITE DE MESES QUE O FOR VAI PERCORRER DE ACORDO COM O SEMESTRE */
                                if($calcSemestre == 1){
                                    $i = 1;
                                    $limiteMes = 8;
                                }else if($calcSemestre == 2){
                                    $i = 7;
                                    $limiteMes = 13;
                                }

                                for($i; $i < $limiteMes ; $i++){
                                    echo "<div class='calendar_gridItem meses'><hr>" . $meses[$i] . "</div>";
                                    
                                    while($row = $stmt2->fetch()){
                                        $mes = new DateTime($row['data_inicio']);
                                        $p_mes = $mes->format('m');
                                        if($p_mes > $i){
                                            break;
                                        }
                                                                        
                                        echo "<div class='calendar_gridItem'>" . date_format(date_create($row['data_inicio']), "d/m/Y"); 
                                        
                                        if($row['data_fim'] != NULL){
                                            echo " - " . date_format(date_create($row['data_fim']), "d/m/Y") . "</div> ";
                                        }else{
                                            echo "</div>";
                                        }
                                        
                                        echo "<div class='calendar_gridItem'>" . $row['motivo'] . "</div>";

                                    }
                                }
                            }
                        ?>
                    </div>
                </div>
            </section>
            
            <!-- GRADE DE MATÉRIAS -- CLASSROOM -->
            <section class="main_contentItem">
                <div class="masterContainer classroomContainer">
                    <?php
                        if(file_exists('_profiles/' . $_SESSION['UID'] . '/classroom_' . $d1_a . '_' . $calcSemestre . '_' . $periodo . '.json')){
                            echo "<div class='tool-bar'>";
                            echo "<div class='button' onClick='modalNewClass()'>";
                            echo "<label><i class='fa-sharp fa-solid fa-square-plus' style='color: #18a528;'></i>Nova Matéria</label>";
                            echo "</div>";
                            echo "</div>";
                            
                            if($arquivoVazio == false){
                                $arquivo = file_get_contents('_profiles/' . $_SESSION['UID'] . '/classroom_' . $d1_a . '_' . $calcSemestre . '_' . $periodo . '.json');
                                $data = json_decode($arquivo);

                                foreach($data as $key => $value){
                    ?>
                    <nav>
                        <div class="side-bar">
                            <div class="menu">
                                <div class="item" data-indice="'<?php echo $key ?>'">
                                    <div class="sub-btn">
                                        <i class='fa-sharp fa-solid fa-layer-group'></i>
                                        <script>
                                            if (window.innerWidth > 500) {
                                                document.write("<label><?php echo $value->sigla; ?></label> &raquo; <?php echo $value->materia; ?>");
                                            } else {
                                                document.write("<label><abbr title='<?php echo $value->materia; ?>'><?php echo $value->sigla; ?></abbr></label>");
                                            }
                                        </script>
                                        <div class="sub-btn-icon">
                                            <label>
                                                <?php 
                                                    if($value->turno == "Manhã"){
                                                        echo "<i class='fa-solid fa-sun menu-icon' title='Manhã'></i>";
                                                    }else if($value->turno == "Tarde"){
                                                        echo $value->turno;
                                                    }else{
                                                        echo "<i class='fa-solid fa-moon menu-icon' title='Noite'></i>";
                                                    }
                                                    echo $value->semana; 
                                                ?>
                                            </label>
                                            <?php
                                                if($value->link_classroom == ""){
                                                    echo "<i class='fa-solid fa-users-slash menu-icon' onClick='modalEditLink(\"". $value->link_classroom ."\", ". $key .")'></i>";
                                                }else{
                                                    echo "<a href='".$value->link_classroom."' target='_blank'><span id='editOFF_". $key ."' style='display: inline-block'><i class='fa-solid fa-users-viewfinder menu-icon'></i></span></a>";
                                                    echo "<span id='editON_". $key ."' style='display: none'><i class='fa-solid fa-users-rays menu-icon' onClick='modalEditLink(\"". $value->link_classroom ."\", ". $key .")'></i></span>";
                                                }
                                                ?>
                                            <i class='fa-solid fa-file-pen menu-icon' onClick="alterarON(<?php echo $key; ?>)" id="editClick"></i>
                                            <i class='fa-solid fa-trash menu-icon' onClick="deleteClass('<?php echo $_SESSION['UID']; ?>', '<?php echo $d1_a; ?>', '<?php echo $calcSemestre; ?>', '<?php echo $periodo; ?>')"></i>
                                        </div>
                                        <i class='fas fa-angle-right dropdown'></i>
                                    </div>
                                    <div class="sub-menu">
                                        <div class="classroom_gridContainer internalGrid">
                                            <div class="classroom_gridItem">
                                                <table class=" tabelas tb_aulas">
                                                    <caption>
                                                        Aulas
                                                        <sup>
                                                            <i class="fa-sharp fa-solid fa-circle-info alterarIcon help" title="Dica: Use os links para adicionar conteúdos sobre a aula."></i>
                                                        </sup>
                                                    </caption>
                                                    <thead>
                                                        <tr>
                                                            <th>Data</th>
                                                            <th>Link</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            if (property_exists($value, "aulas")) { 
                                                                $arr_aulas = $value->aulas;
                                                                $quadro = 'aulas';
                                                                foreach ($arr_aulas as $b => $b_value){ 
                                                                    echo "<tr>";
                                                                    if($b_value->data == "" || $b_value->data == null){
                                                                        echo "<td class='txt_center'>-</td>";
                                                                    }else{
                                                                        echo "<td>" . date_format(date_create($b_value->data), "d/m/Y") . "</td>";

                                                                    }
                                                                    if($b_value->link == "" || $b_value->link == null){
                                                                        echo "<td class='txt_center'>-</td>";
                                                                    }else{
                                                                        echo "<td class='txt_center'><a class='link' href='". $b_value->link ."' target='_blank'><i class='fa-sharp fa-solid fa-link'></i></a></td>";
                                                                    }
                                                                    echo "<td class='txt_center'>" . $b_value->status . "</td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-pen alterarIcon' onClick='modalEditAula(\"".$b_value->data."\", \"".$b_value->link."\", \"".$b_value->status."\", ". $key .", ".$b.")'></i></td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-xmark alterarIcon' 
                                                                    onClick='deletaLinha(". $_SESSION['UID'] .", ". $d1_a .", ". $calcSemestre .", ". $periodo .", ". $key .", ". '"aulas"' .", ". $b .")'></i></td>";
                                                                    
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td class="button btn-indice" colspan="5" onClick="modalNewDay()"><i class="fa-sharp fa-solid fa-square-plus" style="color: #18a528;"></i>Add Novo Dia de Aula</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="classroom_gridItem">
                                                <?php [$nomeProf, $titulacaoProf, $emailProf] = buscaProfessor($value->sigla, $value->turno) ?>
                                                <table class="tabelas tb_prof">
                                                    <caption hidden>Professor<caption>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $nomeProf ?></td>
                                                            <td rowspan="3"><img src="_images/img_avatar.png" alt="Avatar" class="avatar"></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $titulacaoProf;?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><a class="link" href="mailto:<?php echo $emailProf ?>"><?php echo $emailProf ?></a></td>
                                                        <tr>
                                                    </tbody>
                                                </table>
                                                <table class="tabelas tb_tarefas">
                                                    <caption hidden>Atividades</caption>
                                                    <thead>
                                                        <tr>
                                                            <th>Atividades</th>
                                                            <th>Data Entrega</th>
                                                            <th>Link</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            if (property_exists($value, "atividades")) { 
                                                                $arr_atividades = $value->atividades;
                                                                foreach ($arr_atividades as $c => $c_value){ 
                                                                    echo "<tr>";
                                                                    echo "<td>&nbsp;" . $c_value->tarefa . "</td>";
                                                                    if($c_value->data == "" || $c_value->data == null){
                                                                        echo "<td class='txt_center'>-</td>";
                                                                    }else{
                                                                        echo "<td class='txt_center'>" . date_format(date_create($c_value->data), "d/m/Y") . "</td>";
                                                                    }
                                                                    if($c_value->link == "" || $c_value->link == null){
                                                                        echo "<td class='txt_center'>Não definida</td>";
                                                                    }else{
                                                                        echo "<td class='txt_center'><a class='link' href='". $c_value->link ."' target='_blank'><i class='fa-sharp fa-solid fa-link'></i></a></td>";
                                                                    }
                                                                    echo "<td class='txt_center'>" . $c_value->status . "</td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-pen alterarIcon' onClick='modalEditAtividade(\"".$c_value->tarefa."\", \"".$c_value->data."\", \"".$c_value->link."\", \"".$c_value->status."\", ". $key .", ".$c.")'></i></td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-xmark alterarIcon' onClick='deletaLinha(". $_SESSION['UID'] .", ". $d1_a .", ". $calcSemestre .", ". $periodo .", ". $key .", ". '"atividades"' .", ". $c .")'></i></td>";
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td class="button btn-indice" colspan="6" onClick="modalNewTask()"><i class="fa-sharp fa-solid fa-square-plus" style="color: #18a528;"></i>Add Nova Atividade</td>
                                                        </tr>
                                                    <tbody>
                                                </table>
                                                <table class="tabelas tb_trab">
                                                    <caption hidden>Trabalhos</caption>
                                                    <thead>
                                                        <tr>
                                                            <th>Trabalhos</th>
                                                            <th>Data Entrega</th>
                                                            <th>Grupo</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            if (property_exists($value, "trabalhos")) { 
                                                                $arr_trabalhos = $value->trabalhos;
                                                                foreach ($arr_trabalhos as $t => $t_value){ 
                                                                    echo "<tr>";
                                                                    echo "<td>&nbsp;" . $t_value->tema . "</td>";
                                                                    if($t_value->data == "" || $t_value->data == null){
                                                                        echo "<td class='txt_center'>Não definida</td>";
                                                                    }else{
                                                                        echo "<td class='txt_center'>" . date_format(date_create($t_value->data), "d/m/Y") . "</td>";
                                                                    }
                                                                    echo "<td class='txt_center'>" . $t_value->grupo . "</td>";
                                                                    echo "<td class='txt_center'>" . $t_value->status . "</td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-pen alterarIcon' onClick='modalEditTrabalho(\"".$t_value->tema."\", \"".$t_value->data."\", \"".$t_value->grupo."\", \"".$t_value->status."\", ". $key .", ".$t.")'></i></td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-xmark alterarIcon' onClick='deletaLinha(". $_SESSION['UID'] .", ". $d1_a .", ". $calcSemestre .", ". $periodo .", ". $key .", ". '"trabalhos"' .", ". $t .")'></i></td>";
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td class="button btn-indice" colspan="6" onClick="modalNewWork()"><i class="fa-sharp fa-solid fa-square-plus" style="color: #18a528;"></i>Add Novo Trabalho</td>
                                                        </tr>
                                                    <tbody>
                                                </table>
                                                <table class="tabelas tb_provas">
                                                    <caption hidden>Avaliações</caption>
                                                    <thead>
                                                        <tr>
                                                            <th>Avaliações</th>
                                                            <th>Data</th>
                                                            <th>Observações
                                                                <sup>
                                                                    <i class="fa-sharp fa-solid fa-circle-info alterarIcon help" title="Dica: Você pode anotar a matéria que cairá na avaliação."></i>
                                                                </sup>
                                                            </th>
                                                            <th>Nota</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2">Média</td>
                                                            <td>
                                                                <?php
                                                                    if (property_exists($value, "avaliacoes") && !empty($value->avaliacoes)) { 
                                                                        $soma = 0;
                                                                        foreach($value->avaliacoes as $avaliacao){
                                                                            $media = $avaliacao->nota;
                                                                            $soma = $soma + $media;
                                                                        }
                                                                        $media = number_format($soma / count($value->avaliacoes),1);
                                                                        echo $media;
                                                                    }else{
                                                                        $media = "";
                                                                        echo "-";
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td colspan="3">
                                                                <?php
                                                                    if($media >= 0 && $media <= 5.9){
                                                                        echo "Reprovado";
                                                                    }else if($media >= 6 && $media <= 10){
                                                                        echo "Aprovado";
                                                                    }else{
                                                                        echo "-";
                                                                    }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
                                                        <?php
                                                            if (property_exists($value, "avaliacoes")) { 
                                                                $arr_avaliacoes = $value->avaliacoes;
                                                                foreach ($arr_avaliacoes as $a => $a_value){ 
                                                                    echo "<tr>";
                                                                    echo "<td>&nbsp;" . $a_value->nome . "</td>";
                                                                    if($a_value->data == "" || $a_value->data == null){
                                                                        echo "<td class='txt_center'>Não definida</td>";
                                                                    }else{
                                                                        echo "<td class='txt_center'>" . date_format(date_create($a_value->data), "d/m/Y") . "</td>";
                                                                    }
                                                                    echo "<td class='txt_center'>" . $a_value->obs . "</td>";
                                                                    echo "<td class='txt_center'>" . $a_value->nota . "</td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-pen alterarIcon' onClick='modalEditAvaliacao(\"".$a_value->nome."\", \"".$a_value->data."\", \"".$a_value->obs."\", \"".$a_value->nota."\", \"". $key ."\", \"".$a."\")'></i></td>";
                                                                    echo "<td class='alterar". $key ."'><i class='fa-sharp fa-solid fa-square-xmark alterarIcon' onClick='deletaLinha(". $_SESSION['UID'] .", ". $d1_a .", ". $calcSemestre .", ". $periodo .", \"". $key ."\", ". '"avaliacoes"' .", \"". $a ."\")'></i></td>";
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td class="button btn-indice" colspan="6" onClick="modalNewTest()"><i class="fa-sharp fa-solid fa-square-plus" style="color: #18a528;"></i>Add Nova Avaliação</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                    <?php
                            }
                                }
                        }else{
                            echo "<div class='tool-bar'>";
                            echo "<div class='button' onClick='modalConfig()'>";
                            echo "<label><i class='fa-sharp fa-solid fa-gear'></i>&nbsp;Configuração</label>";
                            echo "</div>";
                            echo "</div>";
                        }
                    ?>
                </div>
            </section>
        </div>
    </main>
    <footer class="footer">
        <p>Desenvolvido por <strong>Marcos Beck</strong> | 2022-2023.</p>
        <p><strong><em>Faculdade de Educação Tecnológica do Estado do Rio de Janeiro &bull; Campi Petrópolis</em></strong></p>
    </footer>

    <!-- MODAL CONFIGURATION -->
    <div class="janela-conf" id="janela-conf">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharConfig"></i>
            <?php 
            if($sigla == "" && $faculdade == "" && $matricula == ""){
                echo "<form action='_php/att_cursando.php' method='POST' class='formMargin'>";
            }else{
                echo "<form action='_php/att_cursando.php' method='POST' class='formMargin' hidden >";
            }
            ?>
                <fieldset>
                    <legend>&nbsp;<i class='fa-sharp fa-solid fa-school-flag'></i>Cursando</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Universidade</label>
                        </div>
                        <div class="form-row">
                            <select name="universidade" id="select-sigla" required >
                                <option selected disabled value=""></option>
                                <?php
                                    foreach($universidade as $uni){
                                        echo "<option>" . $uni['sigla'] . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Campi</label>
                        </div>
                        <div class="form-row">
                            <select name="campi" id="select-campi" required disabled>
                                <option selected disabled value=""></option>
                            </select>
                        </div>
                    </div>

                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Curso</label>
                        </div>
                        <div class="form-row">
                            <select name="curso" id="select-curso" required disabled>
                                <option selected disabled value=""></option>
                            </select>
                        </div>
                    </div>

                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data da Matrícula</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="dataMatricula" id="dataMatricula" required >
                        </div>
                    </div>

                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Número da Matrícula</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="matricula" id="numeroMatricula" required >
                        </div>
                    </div>
                    <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                    <div>
                        <input type="submit" value="Salvar">
                    </div>
                </fieldset>
            </form>
            
            <form action="_php/updatePassword.php" method="POST" id="updatePassForm" >
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-lock"></i>Segurança</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Senha Atual</label>
                        </div>
                        <div class="form-row">
                            <input type="password" name="pass-atual" id="pass-atual" required />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Nova Senha</label>
                        </div>
                        <div class="form-row">
                            <input type="password" name="pass-novo" id="pass-novo" required />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Confirmar Senha</label>
                        </div>
                        <div class="form-row">
                            <input type="password" name="pass-confirm" id="pass-confirm" required />
                        </div>
                    </div>
                    <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                    <div>
                        <input type="submit" value="Salvar">
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
    
    <!-- MODAL CRIAR CLASSROOM -->
    <div class="janela-createClass" id="janela-createClass">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="_php/newClassroom.php" method="POST">
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-folder"></i>Matéria</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Sigla</label>
                        </div>
                        <div class="form-row">
                            <select name="sig" id="input-sigla">
                                <option value="IT1">IT1</option>
                                <option value="IT2">IT2</option>
                                <option value="BD1">BD1</option>
                                <option value="BD2">BD2</option>
                                <option value="CEL">CEL</option>
                                <option value="EMP">EMP</option>
                                <option value="ICG">ICG</option>
                                <option value="LFT">LFT</option>
                                <option value="LEI">LEI</option>
                                <option value="MAD">MAD</option>
                                <option value="MAT">MAT</option>
                                <option value="MET">MET</option>
                                <option value="MQA">MQA</option>
                                <option value="OC1">OC1</option>
                                <option value="OC2">OC2</option>
                                <option value="PEA">PEA</option>
                                <option value="POI">POI</option>
                                <option value="PCD">PCD</option>
                                <option value="PRC">PRC</option>
                                <option value="PAV">PAV</option>
                                <option value="PRJ">PRJ</option>
                                <option value="POO">POO</option>
                                <option value="PAI">PAI</option>
                                <option value="RD1">RD1</option>
                                <option value="RD2">RD2</option>
                                <option value="SIN">SIN</option>
                                <option value="SAS">SAS</option>
                                <option value="SAD">SAD</option>
                                <option value="SMH">SMH</option>
                                <option value="SO1">SO1</option>
                                <option value="SO2">SO2</option>
                                <option value="TCD">TCD</option>
                                <option value="TCC">TCC</option>
                            </select>
                            <!-- <input type="text" name="sig" id="input-sigla" /> -->
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Matéria</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="mat" id="mat-name" readonly />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Turno</label>
                        </div>    
                        <div class="form-row">
                            <select name="turno" id="select-turno">
                                <option selected disable value=""></option>
                                <option>Manhã</option>
                                <option disable >Tarde</option>
                                <option>Noite</option>
                            </select>
                        </div>
                    </div> 
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Link do Classroom</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="class" id="input-link" />
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" value="<?php echo $periodo ?>" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NOVA ATIVIDADE -->
    <div class="janela-newTask" id="janela-newTask">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="_php/newTask.php" method="POST" id="form-newTask">
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-folder"></i>Nova Atividade</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Tarefa</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="task-name" id="input-taskName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data de Entrega</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="task-date" id="input-taskDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Link</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="task-link" id="input-taskLink" />
                        </div>
                    </div> 
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="task-status">
                                <option selected disable value=""></option>
                                <option>Entregue</option>
                                <option>Pendente</option>
                                <option>Não Entregue</option>
                                <option>Entregue com Atraso</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" value="" id="inputIndiceTask" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NOVO TRABALHO -->
    <div class="janela-newWork" id="janela-newWork">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="_php/newWork.php" method="POST" id="form-newWork">
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-folder"></i>Novo Trabalho</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Trabalho</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="work-name" id="input-workName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data de Entrega</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="work-date" id="input-workDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Grupo</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="work-group" id="input-workGroupLink" />
                        </div>
                    </div> 
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="work-status">
                                <option selected disable value=""></option>
                                <option>Entregue</option>
                                <option>Pendente</option>
                                <option>Não Entregue</option>
                                <option>Entregue com Atraso</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" value="" id="inputIndiceWork" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NOVA AVALIAÇÃO  -->
    <div class="janela-newTest" id="janela-newTest">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="_php/newTest.php" method="POST" id="form-newTest">
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-folder"></i>Nova Avaliação</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Avaliação</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="test-name" id="input-testName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="test-date" id="input-testDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Observações</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="test-obs" id="input-testObs" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Nota</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="test-nota" id="input-testNota" />
                        </div>
                    </div> 
                </fieldset>
                <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" value="" id="inputIndiceTest" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NOVO DIA DE AULA  -->
    <div class="janela-newDay" id="janela-newDay">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="_php/newDay.php" method="POST" id="form-newDay">
                <fieldset>
                    <legend>&nbsp;<i class="fa-sharp fa-solid fa-folder"></i>Novo Dia de Aula</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="day-date" id="input-dayDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Link</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="day-link" id="input-dayLink" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="day-status">
                                <option selected disable value=""></option>
                                <option>Assistida</option>
                                <option>Pendente</option>
                                <option>Ausente</option>
                                <option>Feriado</option>
                                <option>Recesso</option>
                                <option>Sem Aula</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" value="" id="inputIndiceDay" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL UPLOAD PICTURE -->
    <div class="janela-upload" id="janela-upload">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form enctype="multipart/form-data" action="_php/uploadPhoto.php" method="POST">
                <fieldset>
                    <legend>&nbsp;<i class="fa-solid fa-camera"></i>Carregar Foto</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <input type="file" name="profile-image" id="input-image" />
                            <input type="text" name="userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                        </div>
                        <div class="form-row">
                            <input type="submit" value="Enviar" />
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR LINK DO CLASSROOM -->
    <div class="janela-editLink" id="janela-editLink">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="" method="POST" id="formAlteraLink">
                <fieldset>
                    <legend>&nbsp;<i class='fa-solid fa-desktop menu-icon'></i>Alterar Link do Classroom</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>URL da sala de aula</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="altera_link" id="altera_link" />
                            <input type="text" name="userID" id="link_userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                            <input type="text" name="year" id="link_year" value="<?php echo $d1_a ?>" hidden />
                            <input type="text" name="semestre" id="link_semestre" value="<?php echo $calcSemestre ?>" hidden />
                            <input type="text" name="periodo" id="link_periodo" value="<?php echo $periodo ?>" hidden />
                            <input type="text" name="getID_link" id="getID_link" value="" hidden />
                        </div>
                    </div>
                    <div>
                        <input type="submit" value="Salvar">
                    </div>
                </fieldset>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR DIA DE AULA -->
    <div class="janela-editAula" id="janela-editAula">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="" method="POST" id="formAlteraAula">
                <fieldset>
                    <legend>&nbsp;<i class='fa-solid fa-desktop menu-icon'></i>Alterar Dia de Aula</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="day-date" id="altera-dayDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Link</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="day-link" id="altera-dayLink" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="altera-dayStatus" id='altera-dayStatus' >
                                <option selected disable value=""></option>
                                <option>Assistida</option>
                                <option>Pendente</option>
                                <option>Ausente</option>
                                <option>Feriado</option>
                                <option>Recesso</option>
                                <option>Sem Aula</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" id="aula_userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" id="aula_year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" id="aula_semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" id="aula_periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" id="aula_indice" value="" hidden />
                <input type="text" name="chave" id="aula_chave" value="" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR ATIVIDADES -->
    <div class="janela-editAtividade" id="janela-editAtividade">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="" method="POST" id="formAlteraAtividade">
                <fieldset>
                    <legend>&nbsp;<i class='fa-solid fa-desktop menu-icon'></i>Alterar Atividade</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Tarefa</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="task-name" id="alterar-taskName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data de Entrega</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="task-date" id="alterar-taskDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Link</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="task-link" id="alterar-taskLink" />
                        </div>
                    </div> 
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="alterar_taskStatus" id="alterar_taskStatus">
                                <option selected disable value=""></option>
                                <option>Assistida</option>
                                <option>Pendente</option>
                                <option>Ausente</option>
                                <option>Feriado</option>
                                <option>Recesso</option>
                                <option>Sem Aula</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" id="atividade_userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" id="atividade_year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" id="atividade_semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" id="atividade_periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" id="atividade_indice" value="" hidden />
                <input type="text" name="chave" id="atividade_chave" value="" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR TRABALHOS -->
    <div class="janela-editTrabalho" id="janela-editTrabalho">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="" method="POST" id="formAlteraTrabalho">
                <fieldset>
                    <legend>&nbsp;<i class='fa-solid fa-desktop menu-icon'></i>Alterar Trabalho</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Trabalho</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="work-name" id="alterar-workName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data de Entrega</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="work-date" id="alterar-workDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Grupo</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="work-group" id="alterar-workGroup" />
                        </div>
                    </div> 
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Status</label>
                        </div>
                        <div class="form-row">
                            <select name="work-status" id="alterar-workStatus">
                                <option selected disable value=""></option>
                                <option>Entregue</option>
                                <option>Pendente</option>
                                <option>Não Entregue</option>
                                <option>Entregue com Atraso</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <input type="text" name="userID" id="trabalho_userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                <input type="text" name="year" id="trabalho_year" value="<?php echo $d1_a ?>" hidden />
                <input type="text" name="semestre" id="trabalho_semestre" value="<?php echo $calcSemestre ?>" hidden />
                <input type="text" name="periodo" id="trabalho_periodo" value="<?php echo $periodo ?>" hidden />
                <input type="text" name="indice" id="trabalho_indice" value="" hidden />
                <input type="text" name="chave" id="trabalho_chave" value="" hidden />
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR AVALIAÇÕES -->
    <div class="janela-editAvaliacao" id="janela-editAvaliacao">
        <div class="modal">
            <i class="fa-sharp fa-solid fa-circle-xmark fechar" id="fecharClass"></i>
            <form action="" method="POST" id="formAlteraAvaliacao">
                <fieldset>
                    <legend>&nbsp;<i class='fa-solid fa-desktop menu-icon'></i>Alterar Avaliação</legend>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Avaliação</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="test-name" id="avaliacao-testName" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Data</label>
                        </div>
                        <div class="form-row">
                            <input type="date" name="test-date" id="avaliacao-testDate" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-roW">
                            <label>Observações</label>
                        </div>
                        <div class="form-row">
                            <input type="text" name="test-obs" id="avaliacao-testObs" />
                        </div>
                    </div>
                    <div class="gridform-line">
                        <div class="form-row">
                            <label>Nota</label>
                        </div>    
                        <div class="form-row">
                            <input type="text" name="test-nota" id="avaliacao-testNota" />
                        </div>
                    </div>
                    <input type="text" name="userID" id="avaliacao_userID" value="<?php echo $_SESSION['UID'] ?>" hidden />
                    <input type="text" name="year" id="avaliacao_year" value="<?php echo $d1_a ?>" hidden />
                    <input type="text" name="semestre" id="avaliacao_semestre" value="<?php echo $calcSemestre ?>" hidden />
                    <input type="text" name="periodo" id="avaliacao_periodo" value="<?php echo $periodo ?>" hidden />
                    <input type="text" name="indice" id="avaliacao_indice" value="" hidden />
                    <input type="text" name="chave" id="avaliacao_chave" value="" hidden />
                </fieldset>
                <div>
                    <input type="submit" value="Salvar" />
                </div>
            </form>
        </div>
    </div>
</body>
</html>