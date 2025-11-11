<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMLogout.php
 DESCRIÇÃO: Finaliza a sessão do administrador e redireciona para a tela de login
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

// Inicia a sessão
session_start();

// Remove todas as variáveis da sessão
session_unset();

// Destrói a sessão
session_destroy();

// Redireciona para a página de login
header("Location: ../View/ADMLogin.php");
exit;
