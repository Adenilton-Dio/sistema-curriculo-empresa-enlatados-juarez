<?php

session_start();

// Inclui a classe Administrador antes de desserializar o objeto
require_once '../Model/Administrador.php'; // ajuste o caminho se necessário

// Verifica se o administrador está logado
if (!isset($_SESSION['Administrador'])) {
    header("Location: ADMLogin.php");
    exit;
}

// Desserializa o objeto administrador da sessão
$adm = unserialize($_SESSION['Administrador']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Administrador - Enlatados Juarez</title>

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body, h1, h2, h3, h4, h5 {
            font-family: "Montserrat", sans-serif;
        }

        .w3-sidebar {
            width: 180px;
            background-color: #469cf2ff;
        }

        #main {
            margin-left: 180px;
        }

        .menu-btn {
            font-size: 16px;
            padding: 12px;
        }

        .w3-blue-light {
            background-color: #e6f2ff !important;
        }
    </style>
</head>

<body class="w3-light-grey">

    <!-- Menu lateral -->
    <nav class="w3-sidebar w3-bar-block w3-collapse w3-card w3-animate-left">
        <div class="w3-container w3-center w3-padding-16">
            <img src="../Img/Enlatados.png" style="width: 100%; max-width: 130px;" alt="Logo">
        </div>
        <h4 class="w3-center w3-text-white">ADMIN</h4>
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
            <h1 class="w3-xxlarge">Painel do Administrador</h1>
            <p class="w3-large">Bem-vindo, <b><?php echo htmlspecialchars($adm->getNome(), ENT_QUOTES, 'UTF-8'); ?></b></p>
        </header>

        <div class="w3-container w3-padding-32 w3-center">
            <div class="w3-card-4 w3-white w3-round-large w3-padding w3-animate-bottom w3-blue-light" style="max-width:600px; margin:auto;">
                <h3>Gerenciamento do Sistema de Curriculos</h3>
                <h2>Enlatados Juarez</h2>
                <p>Selecione uma das opções no menu lateral para começar.</p>
                <img src="../Img/Enlatados.png" class="w3-image w3-margin-top" style="width:200px;">
            </div>
        </div>

    </div>

</body>
</html>
