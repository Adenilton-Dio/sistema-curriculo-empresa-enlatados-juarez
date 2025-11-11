<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMCadastrarUsuario.php
 DESCRIÇÃO: Tela de cadastro de usuário (painel do administrador)
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

session_start();

// Mostra erros do PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclui a classe Administrador
require_once '../Model/Administrador.php';

// Verifica login
if (!isset($_SESSION['Administrador'])) {
    header("Location: ADMLogin.php");
    exit;
}

// Desserializa o administrador
$adm = unserialize($_SESSION['Administrador']);

// Inclui a classe de conexão com o banco
require_once '../Model/ConexaoBD.php';

// Obtém a conexão usando a classe
$conn = ConexaoBD::getConexao();

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($nome && $email && $cpf && $senha) {
        // Criptografa a senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuario (nome, email, cpf, senha) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssss", $nome, $email, $cpf, $senhaHash);
            if ($stmt->execute()) {
                $mensagem = "Usuário cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao cadastrar usuário: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensagem = "Erro na preparação da query: " . $conn->error;
        }
    } else {
        $mensagem = "Preencha todos os campos!";
    }
}

// Fecha a conexão
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário - Painel do Administrador</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body, h1, h2, h3, h4, h5 { font-family: "Montserrat", sans-serif; }
        .w3-sidebar { width: 180px; background-color: #003366; }
        #main { margin-left: 180px; }
        .menu-btn { font-size: 16px; padding: 12px; }
        .w3-blue-light { background-color: #e6f2ff !important; }
    </style>
</head>
<body class="w3-light-grey">

    <!-- Menu lateral -->
    <nav class="w3-sidebar w3-blue w3-collapse w3-card w3-animate-left">
        <div class="w3-container w3-center w3-padding-16">
            <img src="../Img/Enlatados.png" style="width: 100%; max-width: 130px;" alt="Logo">
        </div>
        <h4 class="w3-center w3-text-white">ADMIN</h4>
        <a href="ADMPrincipal.php" class="w3-bar-item w3-button w3-hover-light-blue menu-btn">
            <i class="fa fa-home  w3-text-white"></i> Painel
        </a>
        <a href="ADMListarCadastrados.php" class="w3-bar-item w3-button w3-hover-light-blue menu-btn">
            <i class="fa fa-users  w3-text-white"></i> Listar Usuários
        </a>
        <a href="ADMCadastrarUsuario.php" class="w3-bar-item w3-button w3-hover-light-blue menu-btn">
            <i class="fa fa-user-plus  w3-text-white"></i> Cadastrar Usuário
        </a>
        <a href="../Controller/ADMLogout.php" class="w3-bar-item w3-button w3-red menu-btn">
            <i class="fa fa-sign-out"></i> Sair
        </a>
    </nav>

    <!-- Conteúdo principal -->
    <div id="main" class="w3-container">
        <header class="w3-container w3-blue w3-padding-32 w3-center">
            <h1 class="w3-xxlarge">Cadastrar Usuário</h1>
            <p class="w3-large">Bem-vindo, <b><?php echo htmlspecialchars($adm->getNome(), ENT_QUOTES, 'UTF-8'); ?></b></p>
        </header>

        <div class="w3-container w3-padding-32 w3-center">
            <div class="w3-card-4 w3-white w3-round-large w3-padding w3-animate-bottom w3-blue-light" style="max-width:600px; margin:auto;">
                
                <?php if ($mensagem): ?>
                    <div class="w3-panel w3-pale-green w3-round w3-padding">
                        <?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="w3-container w3-padding">
                    <p>
                        <label>Nome</label>
                        <input class="w3-input w3-border" type="text" name="nome" required>
                    </p>
                    <p>
                        <label>E-mail</label>
                        <input class="w3-input w3-border" type="email" name="email" required>
                    </p>
                    <p>
                        <label>CPF</label>
                        <input class="w3-input w3-border" type="text" name="cpf" required>
                    </p>
                    <p>
                        <label>Senha</label>
                        <input class="w3-input w3-border" type="password" name="senha" required>
                    </p>
                    <p>
                        <button class="w3-button w3-green w3-round" type="submit">
                            <i class="fa fa-save"></i> Cadastrar
                        </button>
                    </p>
                </form>

            </div>
        </div>

    </div>

</body>
</html>
