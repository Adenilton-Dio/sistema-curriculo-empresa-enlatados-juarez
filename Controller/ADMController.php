<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMController.php
 DESCRIÇÃO: Controla as ações relacionadas ao login do administrador
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

session_start();

require_once(__DIR__ . '/../Model/ConexaoBD.php');
require_once(__DIR__ . '/../Model/Administrador.php');

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome_form']) && $_POST['nome_form'] === 'frmADMLogin') {

    // Obtém os dados enviados pelo formulário
    $usuarioADM = trim($_POST['txtADMLogin']);
    $senhaADM   = trim($_POST['txtADMSenha']);

    // Cria um objeto da classe Administrador
    $adm = new Administrador();

    // Tenta autenticar com os dados do banco de dados
    if ($adm->autenticar($usuarioADM, $senhaADM)) {

        // Guarda o objeto na sessão
        $_SESSION['Administrador'] = serialize($adm);

        // Redireciona para o painel principal do administrador
        header("Location: ../View/ADMPrincipal.php");
        exit;

    } else {
        // Caso o login falhe, exibe uma mensagem amigável
        echo "<div class='w3-panel w3-red w3-center w3-padding'>
                Usuário ou senha incorretos!
              </div>
              <div class='w3-center'>
                <a href='../View/ADMLogin.php' class='w3-button w3-blue w3-round-large'>
                    Voltar
                </a>
              </div>";
    }

} else {
    // Se o arquivo for acessado diretamente, volta ao login
    header("Location: ../View/ADMLogin.php");
    exit;
}
?>
