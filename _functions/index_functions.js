window.addEventListener('load', function() {
    // Verificar se existe o parâmetro de erro na URL
    var urlParams = new URLSearchParams(window.location.search);
    var erro = urlParams.get('erro');
    
    if (erro === 'notFound') {
        alert("E-mail ou Senha desconhecidos, tente novamente!");
    }
});