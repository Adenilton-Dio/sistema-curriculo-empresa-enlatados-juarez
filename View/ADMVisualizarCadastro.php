<?php
require_once(__DIR__ . '/../Model/ConexaoBD.php');

// Verifica se o ID foi enviado
if (!isset($_GET['id'])) {
    header("Location: ADMListarCadastrados.php");
    exit;
}

$id = intval($_GET['id']);
$conn = ConexaoBD::getConexao();

// Dados pessoais
$sql = "SELECT * FROM usuario WHERE idusuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Formação Acadêmica
$sqlFormacao = "SELECT * FROM formacaoacademica WHERE idusuario = ?";
$stmtFormacao = $conn->prepare($sqlFormacao);
$stmtFormacao->bind_param("i", $id);
$stmtFormacao->execute();
$resultFormacao = $stmtFormacao->get_result();
$formacoes = $resultFormacao->fetch_all(MYSQLI_ASSOC);

// Outras Formações
$sqlOutras = "SELECT * FROM outrasformacoes WHERE idusuario = ?";
$stmtOutras = $conn->prepare($sqlOutras);
$stmtOutras->bind_param("i", $id);
$stmtOutras->execute();
$resultOutras = $stmtOutras->get_result();
$outrasFormacoes = $resultOutras->fetch_all(MYSQLI_ASSOC);

// Experiência Profissional
$sqlExp = "SELECT * FROM experienciaprofissional WHERE idusuario = ?";
$stmtExp = $conn->prepare($sqlExp);
$stmtExp->bind_param("i", $id);
$stmtExp->execute();
$resultExp = $stmtExp->get_result();
$experiencias = $resultExp->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Cadastro - Enlatados Juarez</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script>
        function confirmarExclusao(id) {
            if (confirm("Tem certeza que deseja excluir este usuário?")) {
                window.location.href = "ADMExcluirUsuario.php?id=" + id;
            }
        }
    </script>
</head>
<body class="w3-light-grey">

<div class="w3-container w3-padding-32 w3-center">
    <img src="../Img/Enlatados.png" alt="Logo" style="width:180px;">
    <h2 class="w3-text-blue">Detalhes do Usuário</h2>
</div>

<div class="w3-container w3-card w3-white w3-round-large w3-padding-16" style="width:70%; margin:auto;">

    <?php if ($usuario) { ?>

        <!-- Dados Pessoais -->
        <h3>Dados Pessoais</h3>
        <table class="w3-table w3-striped w3-border">
            <tr><th>ID</th><td><?= $usuario['idusuario']; ?></td></tr>
            <tr><th>Nome</th><td><?= $usuario['nome']; ?></td></tr>
            <tr><th>CPF</th><td><?= $usuario['cpf']; ?></td></tr>
            <tr><th>Email</th><td><?= $usuario['email']; ?></td></tr>
            <tr><th>Data de Nascimento</th><td><?= $usuario['dataNascimento']; ?></td></tr>
            <tr><th>Data de Cadastro</th><td><?= $usuario['data_cadastro']; ?></td></tr>
        </table>

        <!-- Formação Acadêmica -->
        <h3 class="w3-margin-top">Formação Acadêmica</h3>
        <?php if(count($formacoes) > 0): ?>
            <table class="w3-table w3-striped w3-border">
                <tr><th>ID Formação Acadêmica</th><th>ID Usuário</th><th>Início</th><th>Fim</th><th>Descrição do Curso</th></tr>
                <?php foreach($formacoes as $f): ?>
                    <tr>
                        <td><?= $f['idformacaoAcademica']; ?></td>
                         <td><?= $f['idusuario']; ?></td>
                          <td><?= $f['inicio']; ?></td>
                        <td><?= $f['fim']; ?></td>
                        <td><?= $f['descricao']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nenhuma formação acadêmica cadastrada.</p>
        <?php endif; ?>

        <!-- Outras Formações -->
        <h3 class="w3-margin-top">Outras Formações</h3>
        <?php if(count($outrasFormacoes) > 0): ?>
            <table class="w3-table w3-striped w3-border">
                 <tr><th>ID Formação Acadêmica</th><th>ID Usuário</th><th>Início</th><th>Fim</th><th>Descrição do Curso</th></tr>
                <?php foreach($outrasFormacoes as $o): ?>
                    <tr>
                        <td><?= $o['idoutrasformacoes']; ?></td>
                        <td><?= $o['idusuario']; ?></td>
                        <td><?= $o['inicio']; ?></td>
                        <td><?= $o['fim']; ?></td>
                        <td><?= $o['descricao']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nenhuma outra formação cadastrada.</p>
        <?php endif; ?>

        <!-- Experiência Profissional -->
        <h3 class="w3-margin-top">Experiência Profissional</h3>
        <?php if(count($experiencias) > 0): ?>
            <table class="w3-table w3-striped w3-border">
                <tr><th>ID Experiência Profissional</th><th>ID Usuário</th><th>Início</th><th>Fim</th><th>Empresa</th><th>Função</th></tr>
                <?php foreach($experiencias as $e): ?>
                    <tr>
                        <td><?= $e['idexperienciaprofissional']; ?></td>
                        <td><?= $e['idusuario']; ?></td>
                        <td><?= $e['inicio']; ?></td>
                         <td><?= $e['fim']; ?></td>
                        <td><?= $e['empresa']; ?></td>
                        <td><?= $e['descricao']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nenhuma experiência profissional cadastrada.</p>
        <?php endif; ?>

        <!-- Botões -->
        <div class="w3-center w3-margin-top">
            <a href="ADMListarCadastrados.php" class="w3-button w3-blue w3-round-large w3-margin-right">
                <i class="fa fa-arrow-left"></i> Voltar
            </a>

            <a href="ADMEditarUsuario.php?id=<?= $usuario['idusuario']; ?>" 
               class="w3-button w3-green w3-round-large w3-margin-right">
                <i class="fa fa-pencil"></i> Editar Usuário
            </a>

            <button onclick="confirmarExclusao(<?= $usuario['idusuario']; ?>)" 
                    class="w3-button w3-red w3-round-large">
                <i class="fa fa-trash"></i> Excluir Usuário
            </button>
        </div>

    <?php } else { ?>
        <div class="w3-panel w3-red w3-center">
            <p>Usuário não encontrado!</p>
        </div>
        <div class="w3-center">
            <a href="ADMListarCadastrados.php" class="w3-button w3-blue w3-round-large">
                <i class="fa fa-arrow-left"></i> Voltar à Lista
            </a>
        </div>
    <?php } ?>
</div>

</body>
</html>
