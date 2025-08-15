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
    <meta name="description" content="Sala de aula virtual e acadêmica para alunos, professores e instituições">
    <meta name="keywords" content="beckoffice, sala de aula, classroom, instituição, professor, aluno, rede social, faculdade, instituição acadêmica">
    <link rel="stylesheet" href="_css/register_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="icon" type="image/svg+xml" href="_images/favicon-brain-solid.svg" />
    <script defer type="text/javascript" src="_functions/register_functions.js"></script>
    <title>Cadastro</title>
</head>
<body>
    <header>
        <nav>
            <!-- <div class="nav-button">
                <ul>
                    <li>
                        <a href="#" alt="Ícone do Professor"><i class="fa-solid fa-person-chalkboard nav-icon"></i></a>
                    </li>
                    <li>
                        <p>Sou Professor</p>
                    </li>
                    <li>
                        <a href="#" alt="Ícone do Aluno"><i class="fa-solid fa-graduation-cap nav-icon"></i></a>
                    </li>
                    <li>
                        <p>Sou Aluno</p>
                    </li>
                    <li>
                        <a href="#" alt="Ícone da Instituição"><i class="fa-solid fa-building-columns nav-icon"></i></a>
                    </li>
                    <li>
                        <p>Sou Instituição</p>
                    </li>
                </ul>
            </div> -->
        </nav>
    </header>
    <main>
        <form action="_php/user_registration.php" method="POST" class="formRegister" id="form">
            <fieldset>
                <legend class="fieldset_legend">
                    <b>Registrar</b>
                    <a href="index.php" alt="Home"><i class="fa-sharp fa-solid fa-arrow-left-long"></i></a>
                </legend>
                <div class="gridContainer">
                    <div class="gridItem" hidden>
                        <label>Nome</label>
                    </div>
                    <div class="gridItem">
                        <input type="text" name="username" min="5" max="60" placeholder="Nome *" required>
                    </div>

                    <div class="gridItem" hidden>
                        <label>Sobrenome</label>
                    </div>
                    <div class="gridItem">
                        <input type="text" name="lastname" min="5" max="60" placeholder="Sobrenome *" required>
                    </div>
                    
                    <div class="gridItem" hidden>
                        <label>E-mail</label>
                    </div>
                    <div class="gridItem">
                        <input type="email" name="email" id="email" min="5" max="60" placeholder="E-mail *" required>
                    </div>
    
                    <div class="gridItem" hidden>
                        <label>Confirmar E-mail</label>
                    </div>
                    <div class="gridItem">
                        <input type="email" id="email_confirm" min="5" max="60" placeholder="Confirmar E-mail *" required>
                    </div>
    
                    <div class="gridItem" hidden>
                        <label>Senha</label>
                    </div>
                    <div class="gridItem">
                        <input type="password" name="user_pw" id="user_pw" placeholder="Senha *" required>
                    </div>
    
                    <div class="gridItem" hidden>
                        <label>Confirmar Senha</label>
                    </div>
                    <div class="gridItem">
                        <input type="password" id="confirm_pw" placeholder="Confirmar Senha *" required>
                    </div>

                    <div class="gridItem">
                        <input type="submit" value="Cadastrar" class="btn-cadastrar">
                    </div>
                </div>
            </fieldset>
        </form>
    </main>
    <footer>
        <div class="footer">
            <p>Desenvolvido por <strong>Marcos Beck</strong> | 2022-2023.</p>
            <p><strong><em>Faculdade de Educação Tecnológica do Estado do Rio de Janeiro &bull; Campi Petrópolis</em></strong></p>
        </div>
    </footer>
</body>
</html>