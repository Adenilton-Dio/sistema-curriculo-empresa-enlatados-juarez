<?php
session_start();
session_destroy(); // Encerra a sessão do usuário
header("Location: ../View/Login.php"); // Redireciona para a página de login
exit;
?>
