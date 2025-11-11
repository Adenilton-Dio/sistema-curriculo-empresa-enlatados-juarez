<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMExcluirUsuario.php
 DESCRIÇÃO: Exclui um usuário do banco de dados
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

require_once(__DIR__ . '/../Model/ConexaoBD.php');

// Verifica se foi passado o ID do usuário
if (!isset($_GET['id'])) {
    header("Location: ADMListarCadastrados.php");
    exit;
}

$id = intval($_GET['id']);
$conn = ConexaoBD::getConexao();

// Exclui o usuário
$sql = "DELETE FROM usuario WHERE idusuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Usuário excluído com sucesso!'); 
          window.location.href='ADMListarCadastrados.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir usuário!'); 
          window.location.href='ADMListarCadastrados.php';</script>";
}
?>
