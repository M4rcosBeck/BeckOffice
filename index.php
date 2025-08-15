<?php 
    if(isset($_SESSION['UID']) || !empty($_SESSION['UID']) || isset($_COOKIE['lembrar_login']) || !empty($_COOKIE['lembrar_login'])){
        header('location: main.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Marcos Beck">
    <meta name="description" content="Gerenciador de cursos acadêmicos para o aluno.">
    <meta name="keywords" content="beckoffice, sala de aula, classroom, instituição, professor, aluno, rede social, faculdade, instituição acadêmica">
    <link rel="icon" type="image/svg+xml" href="_images/favicon-brain-solid.svg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="_css/index_style.css">
    <script defer type="text/javascript" src="_functions/index_functions.js"></script>
    <title>Beckoffice - Login</title>
</head>
<body>
    <section>
        <div class="form-box">
            <div class="form-value">
                <form action="_php/confirmation.php" method="POST">
                    <h2>BeckOffice</h2>
                    <div class="inputbox">
                        <i class="fa-sharp fa-solid fa-envelope"></i>
                        <input type="email" name="user" required >
                        <label>Email</label>
                    </div>
                    <div class="inputbox">
                        <i class="fa-sharp fa-solid fa-lock"></i>
                        <input type="password" name="pass" required >
                        <label>Senha</label>
                    </div>
                    <div class="forget">
                        <label><input type="checkbox" name="lembrar_login">Lembrar &bull; <a href="#">Esqueceu a Senha?</a></label>
                    </div>
                    <button>Logar</button>
                    <div class="register">
                        <p>Não tem uma conta? <a href="register.php">Registrar</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer">
            <p>Desenvolvido por <strong>Marcos Beck</strong> | 2022-2023.</p>
            <p><strong><em>Faculdade de Educação Tecnológica do Estado do Rio de Janeiro &bull; Campi Petrópolis</em></strong></p>
        </div>
    </footer>
</body>
</html>