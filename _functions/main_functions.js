//EFETUA O LOGOUT DO USUÁRIO
function logoutAccount(){
    window.location.assign("_php/logout.php");
}

//DROPDOWN CALENDAR
$(document).ready(function(){
    $(".btn-calendar").click(function(){

        var windowWidth = $(window).width();
        var maxWidth = 34 * parseFloat($("body").css("font-size"));

        if (windowWidth <= maxWidth) {
            $(this).next(".calendar_gridContainer").slideToggle();
            $(this).find(".dropdown").toggleClass("rotate");
        }
    })
});

//DROPDOWN CLASSROOM
$(document).ready(function(){
    $(".sub-btn").click(function(event){
        if(!$(event.target).hasClass("menu-icon")){
            $(this).next(".sub-menu").slideToggle();
            $(this).find(".dropdown").toggleClass("rotate");
        }
    })
});

//ABRE O MODAL DE CONFIGURAÇÃO
function modalConfig(){
    const m_config = document.getElementById('janela-conf');
    limpaConfiguracao();
    m_config.classList.add('abrir');
    listenSigla.focus();
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharConfig' || e.target.id == 'janela-conf'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE UPLOAD FOTO
function modalUploadPhoto(){
    const m_config = document.getElementById('janela-upload');
    m_config.classList.add('abrir');
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-upload'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE CRIAÇÃO DE CLASSROOM
function modalNewClass(){
    const m_config = document.getElementById('janela-createClass');
    limpaMateria();
    m_config.classList.add('abrir');
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-createClass'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE EDIÇÃO DO LINK DO CLASSROOM
function modalEditLink(p_link, p_id){
    var pegaLink = p_link;
    const m_config = document.getElementById('janela-editLink');
    // limpaMateria();

    m_config.classList.add('abrir');
    document.getElementById('getID_link').value = p_id;

    if(pegaLink != "" && pegaLink != null && pegaLink != undefined){
        document.getElementById('altera_link').value = pegaLink;
    }
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-editLink'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE EDIÇÃO DO DIA DE AULA
function modalEditAula(p_data, p_link, p_status, p_key, p_id){
    const m_config = document.getElementById('janela-editAula');
    // limpaMateria();

    m_config.classList.add('abrir');
    document.getElementById('aula_indice').value = p_key;
    document.getElementById('aula_chave').value = p_id;

    if(p_data != "" && p_data != null && p_data != undefined){
        document.getElementById('altera-dayDate').value = p_data;
    }

    if(p_link != "" && p_link != null && p_link != undefined){
        document.getElementById('altera-dayLink').value = p_link;
    }

    if(p_status != "" && p_status != null && p_status != undefined){
        document.getElementById('altera-dayStatus').value = p_status;
        var selectElement = document.getElementById('altera-dayStatus');
        var options = selectElement.options;

        for (var i = 0; i < options.length; i++) {
            if (options[i].value === p_status.toString()) {
                options[i].selected = true;
                break;
            }
        }
    }
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-editAula'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE EDIÇÃO DE ATIVIDADES
function modalEditAtividade(p_tarefa, p_data, p_link, p_status, p_key, p_id){
    const m_config = document.getElementById('janela-editAtividade');
    // limpaMateria();

    m_config.classList.add('abrir');
    document.getElementById('atividade_indice').value = p_key;
    document.getElementById('atividade_chave').value = p_id;

    if(p_tarefa != "" && p_tarefa != null && p_tarefa != undefined){
        document.getElementById('alterar-taskName').value = p_tarefa;
    }

    if(p_data != "" && p_data != null && p_data != undefined){
        document.getElementById('alterar-taskDate').value = p_data;
    }

    if(p_link != "" && p_link != null && p_link != undefined){
        document.getElementById('alterar-taskLink').value = p_link;
    }

    if(p_status != "" && p_status != null && p_status != undefined){
        document.getElementById('alterar_taskStatus').value = p_status;
        var selectElement = document.getElementById('alterar_taskStatus');
        var options = selectElement.options;

        for (var i = 0; i < options.length; i++) {
            if (options[i].value === p_status.toString()) {
                options[i].selected = true;
                break;
            }
        }
    }
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-editAtividade'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE EDIÇÃO DE ATIVIDADES
function modalEditTrabalho(p_trabalho, p_data, p_link, p_status, p_key, p_id){
    const m_config = document.getElementById('janela-editTrabalho');
    // limpaMateria();

    m_config.classList.add('abrir');
    document.getElementById('trabalho_indice').value = p_key;
    document.getElementById('trabalho_chave').value = p_id;

    if(p_trabalho != "" && p_trabalho != null && p_trabalho != undefined){
        document.getElementById('alterar-workName').value = p_trabalho;
    }

    if(p_data != "" && p_data != null && p_data != undefined){
        document.getElementById('alterar-workDate').value = p_data;
    }

    if(p_link != "" && p_link != null && p_link != undefined){
        document.getElementById('alterar-workGroup').value = p_link;
    }

    if(p_status != "" && p_status != null && p_status != undefined){
        document.getElementById('alterar-workStatus').value = p_status;
        var selectElement = document.getElementById('alterar-workStatus');
        var options = selectElement.options;

        for (var i = 0; i < options.length; i++) {
            if (options[i].value === p_status.toString()) {
                options[i].selected = true;
                break;
            }
        }
    }
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-editTrabalho'){
            m_config.classList.remove('abrir');
        }
    })
}

//ABRE O MODAL DE EDIÇÃO DE ATIVIDADES
function modalEditAvaliacao(p_teste, p_data, p_obs, p_nota, p_key, p_id){
    const m_config = document.getElementById('janela-editAvaliacao');
    // limpaMateria();

    m_config.classList.add('abrir');
    document.getElementById('avaliacao_indice').value = p_key;
    document.getElementById('avaliacao_chave').value = p_id;

    if(p_teste != "" && p_teste != null && p_teste != undefined){
        document.getElementById('avaliacao-testName').value = p_teste;
    }

    if(p_data != "" && p_data != null && p_data != undefined){
        document.getElementById('avaliacao-testDate').value = p_data;
    }

    if(p_obs != "" && p_obs != null && p_obs != undefined){
        document.getElementById('avaliacao-testObs').value = p_obs;
    }
    
    if(p_nota != "" && p_nota != null && p_nota != undefined){
        document.getElementById('avaliacao-testNota').value = p_nota;
    }
    
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-editAvaliacao'){
            m_config.classList.remove('abrir');
        }
    })
}

//ESCUTA A INPUTBOX DA SIGLA PARA ESCREVER A DESCRIÇÃO NA MATÉRIA
const input = document.querySelector("#input-sigla");
const addinput = document.querySelector("#mat-name");

input.addEventListener("change", function(e){
    switch(input.value){
        case 'IT1': addinput.value = 'Inglês Técnico 1'; break;
        case 'IT2': addinput.value = 'Inglês Técnico 2'; break;
        case 'BD1': addinput.value = 'Banco de Dados 1'; break;
        case 'BD2': addinput.value = 'Banco de Dados 2'; break;
        case 'CEL': addinput.value = 'Comércio Eletrônico'; break;
        case 'EMP': addinput.value = 'Empreendedorismo'; break;
        case 'ICG': addinput.value = 'Introdução à Computação Gráfica'; break;
        case 'LFT': addinput.value = 'Laboratório de Fundamentos em TIC'; break;
        case 'LEI': addinput.value = 'Legislação em Informática'; break;
        case 'MAD': addinput.value = 'Matemática Discreta'; break;
        case 'MAT': addinput.value = 'Matemática'; break;
        case 'MET': addinput.value = 'Metodologia de Pesquisa'; break;
        case 'MQA': addinput.value = 'Métodos Quantitativos Aplicados a TIC'; break;
        case 'OC1': addinput.value = 'Organização de Computadores 1'; break;
        case 'OC2': addinput.value = 'Organização de Computadores 2'; break;
        case 'PEA': addinput.value = 'Planejamento Estratégico Aplicado a TIC'; break;
        case 'POI': addinput.value = 'Português Instrumental'; break;
        case 'PCD': addinput.value = 'Princípios de Comunicação de Dados'; break;
        case 'PRC': addinput.value = 'Programação e Estrutura de Dados em C'; break;
        case 'PAV': addinput.value = 'Programação em Ambiente Visual'; break;
        case 'PRJ': addinput.value = 'Programação em Java'; break;
        case 'POO': addinput.value = 'Programação Orientada a Objetos e Algoritmos em C++'; break;
        case 'PAI': addinput.value = 'Psicologia Aplicada a Informática'; break;
        case 'RD1': addinput.value = 'Redes de Computadores 1'; break;
        case 'RD2': addinput.value = 'Redes de Computadores 2'; break;
        case 'SIN': addinput.value = 'Segurança da Informação'; break;
        case 'SAS': addinput.value = 'Segurança e Auditoria de Sistemas'; break;
        case 'SAD': addinput.value = 'Sistemas de Apoio à Decisão'; break;
        case 'SMH': addinput.value = 'Sistemas Multimídia e Hipermídia'; break;
        case 'SO1': addinput.value = 'Sistemas Operacionais 1'; break;
        case 'SO2': addinput.value = 'Sistemas Operacionais 2'; break;
        case 'TCD': addinput.value = 'Tecnologia de Comunicação de Dados'; break;
        case 'TCC': addinput.value = 'Trabalho de Conclusão de Curso'; break;
        default: addinput.value = ""; break;
    }
}); 

//ADICIONA UM NOVO DIA DE AULA A ARRAY QUE COMPLETA O JSON
function addNewDay(){
    var aulaData = document.getElementById('aulaData').value;
    var aulaLink = document.getElementById('aulaLink').value;
    var aulaStatus = document.getElementById('aulaStatus').value;

    if(aulaData == ""){
        alert("É necessário preencher uma data para o dia da aula.");
    }else{
        if(aulaLink == ""){
            aulaLink = "#";
        }

        document.getElementById("daysAdd").innerHTML += aulaData + ' - ' + aulaLink + ' - ' + aulaStatus + '<br>';
        
        document.getElementById('aulaData').value = "";
        document.getElementById('aulaLink').value = "";
        document.getElementById('aulaStatus').value = "";
    }

}

//ABRE O MODAL DE CRIAÇÃO DE ATIVIDADE
function modalNewTask(){
    const m_config = document.getElementById('janela-newTask');
    m_config.classList.add('abrir');
    
    // Obter o índice do botão clicado
    var indiceSelecionado = null;
    var itens = document.getElementsByClassName('item');
    
    for (var i = 0; i < itens.length; i++) {
        itens[i].addEventListener('click', function() {
            indiceSelecionado = this.dataset.indice;
            
            // Atribuir o índice ao botão de submit do formulário
            var btnSubmit = document.getElementById('inputIndiceTask'); 
            btnSubmit.value = indiceSelecionado;
        });
    }
    
    //Fecha o Modal ao escutar um novo clique fora da box ou no X.
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-newTask'){
            m_config.classList.remove('abrir');
        }
    }) 
}

//ABRE O MODAL DE CRIAÇÃO DE TRABALHOS
function modalNewWork(){
    const m_config = document.getElementById('janela-newWork');
    m_config.classList.add('abrir');
    
    // Obter o índice do botão clicado
    var indiceSelecionado = null;
    var itens = document.getElementsByClassName('item');
    
    for (var i = 0; i < itens.length; i++) {
        itens[i].addEventListener('click', function() {
            indiceSelecionado = this.dataset.indice;
            
            // Atribuir o índice ao botão de submit do formulário
            var btnSubmit = document.getElementById('inputIndiceWork'); 
            btnSubmit.value = indiceSelecionado;
        });
    }
    
    //Fecha o Modal ao escutar um novo clique fora da box ou no X.
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-newWork'){
            m_config.classList.remove('abrir');
        }
    }) 
}

//ABRE O MODAL DE CRIAÇÃO DE AVALIAÇÕES
function modalNewTest(){
    const m_config = document.getElementById('janela-newTest');
    m_config.classList.add('abrir');
    
    // Obter o índice do botão clicado
    var indiceSelecionado = null;
    var itens = document.getElementsByClassName('item');
    
    for (var i = 0; i < itens.length; i++) {
        itens[i].addEventListener('click', function() {
            indiceSelecionado = this.dataset.indice;
            
            // Atribuir o índice ao botão de submit do formulário
            var btnSubmit = document.getElementById('inputIndiceTest'); 
            btnSubmit.value = indiceSelecionado;
        });
    }
    
    //Fecha o Modal ao escutar um novo clique fora da box ou no X.
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-newTest'){
            m_config.classList.remove('abrir');
        }
    }) 
}

//ABRE O MODAL DE ADIÇÃO DE DIAS DE AULA
function modalNewDay(){
    const m_config = document.getElementById('janela-newDay');
    m_config.classList.add('abrir');
    
    // Obter o índice do botão clicado
    var indiceSelecionado = null;
    var itens = document.getElementsByClassName('item');
    
    for (var i = 0; i < itens.length; i++) {
        itens[i].addEventListener('click', function() {
            indiceSelecionado = this.dataset.indice;
            
            // Atribuir o índice ao botão de submit do formulário
            var btnSubmit = document.getElementById('inputIndiceDay'); 
            btnSubmit.value = indiceSelecionado;
        });
    }
    
    //Fecha o Modal ao escutar um novo clique fora da box ou no X.
    m_config.addEventListener('click', (e) => {
        if(e.target.id == 'fecharClass' || e.target.id == 'janela-newDay'){
            m_config.classList.remove('abrir');
        }
    }) 
}

//DELETA A CLASSROOM CLICADA
function deleteClass(p_userID, p_year, p_semestre, p_periodo) {
    var indiceSelecionado = null;
    var f_userID = p_userID;
    var f_year = p_year;
    var f_semestre = p_semestre;
    var f_periodo = p_periodo;
  
    var del = prompt('Digite DELETE no campo abaixo para confirmar a exclusão da classroom.');
    var itens = document.getElementsByClassName('item');

    for (var i = 0; i < itens.length; i++) {
        itens[i].addEventListener('click', function(){
            indiceSelecionado = this.dataset.indice;        
            
            if (del === "DELETE") {
                $.ajax({
                    type: 'POST',
                    url: '_php/deleteClass.php',
                    data: {
                        indice: indiceSelecionado,
                        userID: f_userID,
                        year: f_year,
                        semestre: f_semestre,
                        periodo: f_periodo
                    },
                    success: function () {
                        history.go();
                    },
                    error: function () {
                        alert("Não foi possível excluir a Classroom selecionada!");
                        del = null;
                        history.go();
                    }
                });
            }else{
                alert("A palavra de confirmação não foi inserida corretamente!");
                del = null;
                history.go();
            }
        });
    }
}

//ESCUTA A TEXTBOX DA SIGLA DA UNIVERSIDADE PARA PROCURAR O NOME E O CURSO
const listenSigla = document.querySelector("#select-sigla");
const listenCampi = document.querySelector('#select-campi');
const listenCurso = document.querySelector('#select-curso');

listenSigla.addEventListener("change", function(e){
    if(listenSigla != null || listenSigla != ""){
        var getInputSigla = document.getElementById('select-sigla');
        
        $.ajax({
            type: 'POST',
            url: '_php/infoCampi.php',
            data: {
                input: getInputSigla.value
            },
            success: function(data){
                var selectCampi = document.getElementById('select-campi');
                
                // Limpar as opções existentes, exceto a primeira opção vazia
                while (selectCampi.options.length > 1) {
                    selectCampi.remove(1);
                }
                
                // Adicionar as opções com os dados recebidos
                for (var i = 0; i < data.length; i++) {
                    var option = document.createElement('option');
                    option.value = data[i].campi;
                    option.text = data[i].campi;
                    selectCampi.appendChild(option);
                }
                
                // Habilitar o select após adicionar as opções
                listenCampi.removeAttribute('disabled');
            },
            error: function(){
                alert("AJAX FAIL 1");
            }
        });
    }
});

listenCampi.addEventListener("change", function(e){
    if(listenCampi != null || listenCampi != ""){
        var getInputSigla = document.getElementById('select-sigla');
        var getInputCampi = document.getElementById('select-campi');
        
        $.ajax({
            type: 'POST',
            url: '_php/infoCurso.php',
            data: {
                inputSigla: getInputSigla.value,
                inputCampi: getInputCampi.value
            },
            success: function(data){
                var selectCurso = document.getElementById('select-curso');
                
                // Limpar as opções existentes, exceto a primeira opção vazia
                while (selectCurso.options.length > 1) {
                    selectCurso.remove(1);
                }
                
                // Adicionar as opções com os dados recebidos
                for (var i = 0; i < data.length; i++) {
                    var option = document.createElement('option');
                    option.value = data[i].nomeCurso;
                    option.text = data[i].nomeCurso;
                    selectCurso.appendChild(option);
                }
                
                // Habilitar o select após adicionar as opções
                listenCurso.removeAttribute('disabled');
            },
            error: function(error) {
                console.log("AJAX Error: " + error); // Exibe a mensagem de erro no console
            }
        });
    }
});

function carregarFotoPerfil(){
    var getIMG = document.getElementById("photoProfile");
    var getPHOTO = document.getElementById("userPhoto");
    var getUserID = getIMG.getAttribute('name');
    var getUserPHOTO = getPHOTO.getAttribute('name');
    
    $.ajax({
        type: 'POST',
        url: '_php/updatePhoto.php',
        data: {
            userID: getUserID
        },
        success: function(data){
            if(data != getUserPHOTO && getUserPHOTO != null && data != null){
                history.go();
            }
        },
        error: function(error){
            console.log("AJAX Error: " + error); // Exibe a mensagem de erro no console
        }
    });
}

document.addEventListener("DOMContentLoaded", carregarFotoPerfil);

//LIMPA OS CAMPOS DA CONFIGURAÇÃO
function limpaConfiguracao(){
    const listenCampi = document.querySelector('#select-campi');
    const listenCurso = document.querySelector('#select-curso');
    
    document.getElementById('select-sigla').value = "";
    document.getElementById('select-campi').value = "";
    document.getElementById('select-curso').value = "";
    document.getElementById('dataMatricula').value = "";
    document.getElementById('numeroMatricula').value = "";
    document.getElementById('pass-atual').value = "";
    document.getElementById('pass-novo').value = "";
    document.getElementById('pass-confirm').value = "";

    listenCampi.setAttribute('disabled', 'disabled');
    listenCurso.setAttribute('disabled', 'disabled');
}

//LIMPA OS CAMPOS DA CONFIGURAÇÃO
function limpaMateria(){  
    document.getElementById('input-sigla').value = "";
    document.getElementById('mat-name').value = "";
    document.getElementById('select-turno').value = "";
    document.getElementById('input-link').value = "";
}

//ESCUTA OS CAMPOS DE ALTERAÇÃO DE SENHA PARA CONFIRMAR SE SÃO IDÊNTICAS
document.getElementById("updatePassForm").addEventListener('submit', function(event){
    var new_pass = document.getElementById('pass-novo').value;
    var new_pass_id = document.getElementById('pass-novo');
    var confirm_pass = document.getElementById('pass-confirm').value;
    var confirm_pass_id = document.getElementById('pass-confirm');

    if(new_pass !== confirm_pass){
        new_pass_id.classList.add('borderError');
        confirm_pass_id.classList.add('borderError');
        alert('Os campos de senha não coincidem!');
        event.preventDefault();
    }else{
        new_pass_id.classList.remove('borderError');
        confirm_pass_id.classList.remove('borderError');
    }
});

function alterarON(key){
    var getElementos = document.getElementsByClassName('alterar'+key);
    var idON = document.getElementById('editON_'+key);
    var idOFF = document.getElementById('editOFF_'+key);
    
    for(var i = 0; i < getElementos.length; i++){
        var elemento = getElementos[i];
        if(elemento.style.display === 'table-cell'){
            elemento.style.display = 'none';
        }else{
            elemento.style.display = 'table-cell';
        }
    }

    if(idON.style.display === 'none'){
        idON.style.display = "inline-block";
        idOFF.style.display = "none";
    }else{
        idON.style.display = "none";
        idOFF.style.display = "inline-block";
    }
}

//DELETA O ITEM DA CLASSROOM
function deletaLinha(p_userID, p_year, p_semestre, p_periodo, p_indice, p_quadro, p_item) {
    var f_userID = p_userID; //id do usuário
    var f_year = p_year; //ano
    var f_semestre = p_semestre; //semestre
    var f_periodo = p_periodo; //periodo
    var f_indice = p_indice;
    var f_quadro = p_quadro; //pega o quadro se é aula, atividade, trabalho ou avaliação 
    var f_item = p_item; //indice do item
  
    var del = confirm('Confirmar a exclusão do item?');

    if(del) {
        $.ajax({
            type: 'POST',
            url: '_php/deleteItem.php',
            data: {
                userID: f_userID,
                year: f_year,
                semestre: f_semestre,
                periodo: f_periodo,
                indice: f_indice,
                quadro: f_quadro,
                item: f_item
            },
            success: function () {
                history.go();
            },
            error: function () {
                alert("Não foi possível excluir o item selecionada");
                del = null;
                history.go();
            }
        });
    }else{
        del = null;
        history.go();
    }
}

//ESCUTA OS CAMPOS DE ALTERAÇÃO DE LINK DO CLASSROOM
document.getElementById("formAlteraLink").addEventListener('submit', function(event){
    var f_altera_link = document.getElementById('altera_link').value;
    var f_userID = document.getElementById('link_userID').value;
    var f_year = document.getElementById('link_year').value;
    var f_semestre = document.getElementById('link_semestre').value;
    var f_periodo = document.getElementById('link_periodo').value;
    var f_getID_link = document.getElementById('getID_link').value;
    
    $.ajax({
        type: 'POST',
        url: '_php/updateLinkClass.php',
        data: {
            url: f_altera_link,
            userID: f_userID,
            year: f_year,
            semestre: f_semestre,
            periodo: f_periodo,
            indice: f_getID_link 
        },
        success: function () {
            history.go();
        },
        error: function () {
            alert("Não foi possível alterar o link para a sala de aula.");
            event.preventDefault();
            history.go();
        }
    });
});

//ESCUTA OS CAMPOS DE ALTERAÇÃO DAS AULAS
document.getElementById("formAlteraAula").addEventListener('submit', function(event){
    var f_altera_aulaData = document.getElementById('altera-dayDate').value;
    var f_altera_aulaLink = document.getElementById('altera-dayLink').value;
    var f_altera_aulaStatus = document.getElementById('altera-dayStatus').value;

    var f_userID = document.getElementById('aula_userID').value;
    var f_year = document.getElementById('aula_year').value;
    var f_semestre = document.getElementById('aula_semestre').value;
    var f_periodo = document.getElementById('aula_periodo').value;
    var f_indice = document.getElementById('aula_indice').value;
    var f_chave = document.getElementById('aula_chave').value;

    $.ajax({
        type: 'POST',
        url: '_php/updateAula.php',
        data: {
            data: f_altera_aulaData,
            link: f_altera_aulaLink,
            status: f_altera_aulaStatus,
            userID: f_userID,
            year: f_year,
            semestre: f_semestre,
            periodo: f_periodo,
            indice: f_indice,
            chave: f_chave
        },
        success: function () {
            history.go();
        },
        error: function () {
            alert("Não foi possível alterar as informações do dia de aula.");
            event.preventDefault();
            history.go();
        }
    });
});

//ESCUTA OS CAMPOS DE ALTERAÇÃO DAS ATIVIDADES
document.getElementById("formAlteraAtividade").addEventListener('submit', function(event){
    var f_altera_atividadeTarefa = document.getElementById('alterar-taskName').value;
    var f_altera_atividadeData = document.getElementById('alterar-taskDate').value;
    var f_altera_atividadeLink = document.getElementById('alterar-taskLink').value;
    var f_altera_atividadeStatus = document.getElementById('alterar_taskStatus').value;

    var f_userID = document.getElementById('atividade_userID').value;
    var f_year = document.getElementById('atividade_year').value;
    var f_semestre = document.getElementById('atividade_semestre').value;
    var f_periodo = document.getElementById('atividade_periodo').value;
    var f_indice = document.getElementById('atividade_indice').value;
    var f_chave = document.getElementById('atividade_chave').value;

    $.ajax({
        type: 'POST',
        url: '_php/updateAtividade.php',
        data: {
            tarefa: f_altera_atividadeTarefa,
            data: f_altera_atividadeData,
            link: f_altera_atividadeLink,
            status: f_altera_atividadeStatus,
            userID: f_userID,
            year: f_year,
            semestre: f_semestre,
            periodo: f_periodo,
            indice: f_indice,
            chave: f_chave
        },
        success: function () {
            history.go();
        },
        error: function () {
            alert("Não foi possível alterar as informações na atividade.");
            event.preventDefault();
            history.go();
        }
    });
});

//ESCUTA OS CAMPOS DE ALTERAÇÃO DOS TRABALHOS
document.getElementById("formAlteraTrabalho").addEventListener('submit', function(event){
    var f_altera_trabalhoTema = document.getElementById('alterar-workName').value;
    var f_altera_trabalhoData = document.getElementById('alterar-workDate').value;
    var f_altera_trabalhoGrupo = document.getElementById('alterar-workGroup').value;
    var f_altera_trabalhoStatus = document.getElementById('alterar-workStatus').value;

    var f_userID = document.getElementById('trabalho_userID').value;
    var f_year = document.getElementById('trabalho_year').value;
    var f_semestre = document.getElementById('trabalho_semestre').value;
    var f_periodo = document.getElementById('trabalho_periodo').value;
    var f_indice = document.getElementById('trabalho_indice').value;
    var f_chave = document.getElementById('trabalho_chave').value;

    $.ajax({
        type: 'POST',
        url: '_php/updateTrabalho.php',
        data: {
            tema: f_altera_trabalhoTema,
            data: f_altera_trabalhoData,
            grupo: f_altera_trabalhoGrupo,
            status: f_altera_trabalhoStatus,
            userID: f_userID,
            year: f_year,
            semestre: f_semestre,
            periodo: f_periodo,
            indice: f_indice,
            chave: f_chave
        },
        success: function () {
            history.go();
        },
        error: function () {
            alert("Não foi possível alterar as informações no trabalho.");
            event.preventDefault();
            history.go();
        }
    });
});

//ESCUTA OS CAMPOS DE ALTERAÇÃO DAS AVALIAÇÕES
document.getElementById("formAlteraAvaliacao").addEventListener('submit', function(event){
    var f_altera_avaliacaoNome = document.getElementById('avaliacao-testName').value;
    var f_altera_avaliacaoData = document.getElementById('avaliacao-testDate').value;
    var f_altera_avaliacaoObs = document.getElementById('avaliacao-testObs').value;
    var f_altera_avaliacaoNota = document.getElementById('avaliacao-testNota').value;

    var f_userID = document.getElementById('avaliacao_userID').value;
    var f_year = document.getElementById('avaliacao_year').value;
    var f_semestre = document.getElementById('avaliacao_semestre').value;
    var f_periodo = document.getElementById('avaliacao_periodo').value;
    var f_indice = document.getElementById('avaliacao_indice').value;
    var f_chave = document.getElementById('avaliacao_chave').value;

    $.ajax({
        type: 'POST',
        url: '_php/updateAvaliacao.php',
        data: {
            av_nome: f_altera_avaliacaoNome,
            av_data: f_altera_avaliacaoData,
            av_obs: f_altera_avaliacaoObs,
            av_nota: f_altera_avaliacaoNota,
            userID: f_userID,
            year: f_year,
            semestre: f_semestre,
            periodo: f_periodo,
            indice: f_indice,
            chave: f_chave
        },
        success: function () {
            history.go();
        },
        error: function () {
            alert("Não foi possível alterar as informações na avaliação.");
            event.preventDefault();
            history.go();
        }
    });
});