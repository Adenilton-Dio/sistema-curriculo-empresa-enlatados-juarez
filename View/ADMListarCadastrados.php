<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMListarCadastrados.php
 DESCRIÇÃO: Lista todos os usuários cadastrados e permite visualizar detalhes
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

require_once(__DIR__ . '/../Model/ConexaoBD.php');

// Conexão
$conn = ConexaoBD::getConexao();
$sql = "SELECT idusuario, nome, cpf, email, dataNascimento, data_cadastro FROM usuario";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Enlatados Juarez - Usuários Cadastrados</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="w3-light-grey">

    <div class="w3-container w3-padding-32 w3-center">
        <img src="../Img/Enlatados.png" alt="Logo" style="width:180px;">
        <h2 class="w3-text-blue">Usuários Cadastrados</h2>
    </div>

    <div class="w3-container w3-card w3-white w3-round-large w3-padding-16" style="width:85%; margin:auto;">

        <table class="w3-table-all w3-hoverable w3-centered">
            <thead class="w3-blue">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Email</th>
                    <th>Data de Nascimento</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['idusuario']; ?></td>
                        <td><?php echo $row['nome']; ?></td>
                        <td><?php echo $row['cpf']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['dataNascimento']; ?></td>
                        <td><?php echo $row['data_cadastro']; ?></td>
                        <td>
                            <a href="ADMVisualizarCadastro.php?id=<?php echo $row['idusuario']; ?>" 
                               class="w3-button w3-blue w3-round-large">
                               <i class="fa fa-eye"></i> Visualizar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="w3-center w3-margin-top">
            <a href="ADMPrincipal.php" class="w3-button w3-blue w3-round-large">
                <i class="fa fa-arrow-left"></i> Voltar ao Painel
            </a>
        </div>
    </div>

</body>
</html>
