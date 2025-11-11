<?php
/*
-------------------------------------------------------
 ARQUIVO: ADMEditarUsuario.php
 DESCRIÇÃO: Permite ao administrador editar os dados de um usuário
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

require_once(__DIR__ . '/../Model/ConexaoBD.php');

// Verifica se o ID foi enviado
if (!isset($_GET['id'])) {
    header("Location: ADMListarCadastrados.php");
    exit;
}

$id = intval($_GET['id']);
$conn = ConexaoBD::getConexao();

// Atualiza se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['txtNome'];
    $cpf = $_POST['txtCpf'];
    $email = $_POST['txtEmail'];
    $dataNascimento = $_POST['txtDataNascimento'];

    $sql = "UPDATE usuario SET nome=?, cpf=?, email=?, dataNascimento=? WHERE idusuario=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nome, $cpf, $email, $dataNascimento, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Usuário atualizado com sucesso!'); 
              window.location.href='ADMListarCadastrados.php';</script>";
        exit;
    } else {
        echo "<script>alert('Erro ao atualizar usuário!');</script>";
    }
}

// Busca os dados atuais
$sql = "SELECT * FROM usuario WHERE idusuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário - Enlatados Juarez</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="w3-light-grey">

    <div class="w3-container w3-padding-32 w3-center">
        <img src="../Img/Enlatados.png" alt="Logo" style="width:180px;">
        <h2 class="w3-text-blue">Editar Usuário</h2>
    </div>

    <div class="w3-container w3-card w3-white w3-round-large w3-padding-24" style="width:60%; margin:auto;">
        <form method="post" class="w3-container w3-padding">

            <label><b>Nome:</b></label>
            <input class="w3-input w3-border w3-round-large" type="text" name="txtNome"
                   value="<?php echo $usuario['nome']; ?>" required>

            <label class="w3-margin-top"><b>CPF:</b></label>
            <input class="w3-input w3-border w3-round-large" type="text" name="txtCpf"
                   value="<?php echo $usuario['cpf']; ?>" required>

            <label class="w3-margin-top"><b>Email:</b></label>
            <input class="w3-input w3-border w3-round-large" type="email" name="txtEmail"
                   value="<?php echo $usuario['email']; ?>" required>

            <label class="w3-margin-top"><b>Data de Nascimento:</b></label>
            <input class="w3-input w3-border w3-round-large" type="date" name="txtDataNascimento"
                   value="<?php echo $usuario['dataNascimento']; ?>" required>

            <div class="w3-center w3-margin-top">
                <button class="w3-button w3-green w3-round-large w3-margin-right" type="submit">
                    <i class="fa fa-save"></i> Salvar Alterações
                </button>
                <a href="ADMVisualizarCadastro.php?id=<?php echo $usuario['idusuario']; ?>"
                   class="w3-button w3-blue w3-round-large">
                    <i class="fa fa-arrow-left"></i> Voltar
                </a>
            </div>
        </form>
    </div>

</body>
</html>
