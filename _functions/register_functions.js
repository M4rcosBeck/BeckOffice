window.addEventListener('load', function() {
    // Verificar se existe o parâmetro de erro na URL
    var urlParams = new URLSearchParams(window.location.search);
    var erro = urlParams.get('erro');
      
    if (erro === 'email') {
        alert("O cadastro não foi realizado. Já existe um registro com esse e-mail.");
    }
});


document.getElementById("form").addEventListener('submit', function(event){
    var fr_email = document.getElementById('email').value;
    var fr_email_id = document.getElementById('email');
    var st_email = document.getElementById('email_confirm').value;
    var st_email_id = document.getElementById('email_confirm');

    if(fr_email !== st_email){
        fr_email_id.classList.add('borderError');
        st_email_id.classList.add('borderError');
        alert('Os campos de e-mail não coincidem!');
        event.preventDefault();
    }else{
        fr_email_id.classList.remove('borderError');
        st_email_id.classList.remove('borderError');
    }
});

document.getElementById("form").addEventListener('submit', function(event){
    var fr_pass = document.getElementById('user_pw').value;
    var fr_pass_id = document.getElementById('user_pw');
    var st_pass = document.getElementById('confirm_pw').value;
    var st_pass_id = document.getElementById('confirm_pw');
    
    if(fr_pass !== st_pass){
        fr_pass_id.classList.add('borderError');
        st_pass_id.classList.add('borderError');
        alert('Os campos de senha não coincidem!');
        event.preventDefault();
    }else{
        fr_pass_id.classList.remove('borderError');
        st_pass_id.classList.remove('borderError');
    }
});