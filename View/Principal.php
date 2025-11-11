<?php
if (!isset($_SESSION)) {
    session_start();
}

include_once '../Model/Usuario.php';
include_once '../Model/ConexaoBD.php';

$con = new ConexaoBD();
$conn = $con->conectar();

$usuario = null;

if (isset($_SESSION['Usuario'])) {
    $usuario = unserialize($_SESSION['Usuario']);
    $idusuario = $usuario->getID();
} else {
    header("Location: Login.php");
    exit;
}

// Buscar registros existentes
$formacoes = $conn->query("SELECT * FROM formacaoacademica WHERE idusuario = $idusuario");
$outras = $conn->query("SELECT * FROM outrasformacoes WHERE idusuario = $idusuario");
$experiencias = $conn->query("SELECT * FROM experienciaprofissional WHERE idusuario = $idusuario");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Usuário - Enlatados Juarez</title>
    
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
   <style>
        body,h1,h2,h3,h4,h5,h6 { font-family: "Montserrat", sans-serif; }
        .w3-sidebar { width: 130px; background-color: #469cf2ff; position: fixed; height: 100%; }
        #main { margin-left: 140px; padding: 20px; }
        .w3-card { margin-bottom: 25px; border-radius: 10px; }
        .section-title { background-color: #469cf2ff; color: white; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; border-radius: 10px 10px 0 0; }
        .section-body { background-color: white; padding: 16px; border-radius: 0 0 10px 10px; }
        .w3-input, textarea { margin-bottom: 10px; }
        .action-btn { margin: 2px; }
    </style>
</head>


<body class="w3-light-grey">

    <!-- Sidebar -->
    <nav class="w3-sidebar w3-bar-block w3-center w3-blue">
        <a href="#" class="w3-bar-item w3-button w3-hover-light-grey w3-text-light-grey" onclick="scrollToSection('home')">
            <i class="fa fa-home w3-xxlarge"></i><p>HOME</p>
        </a>
        <a href="#" class="w3-bar-item w3-button w3-hover-light-grey w3-text-light-grey" onclick="scrollToSection('dadosPessoaisCard')">
            <i class="fa fa-user w3-xxlarge"></i><p>Dados</p>
        </a>
        <a href="#" class="w3-bar-item w3-button w3-hover-light-grey w3-text-light-grey" onclick="scrollToSection('formacaoCard')">
            <i class="fa fa-mortar-board w3-xxlarge"></i><p>Formação</p>
        </a>
        <a href="#" class="w3-bar-item w3-button w3-hover-light-grey w3-text-light-grey" onclick="scrollToSection('outrasFormacoesCard')">
            <i class="fa fa-graduation-cap w3-xxlarge"></i><p>Outras<br>Formações</p>
        </a>
        <a href="#" class="w3-bar-item w3-button w3-hover-light-grey w3-text-light-grey" onclick="scrollToSection('experienciaCard')">
            <i class="fa fa-briefcase w3-xxlarge"></i><p>Experiência</p>
        </a>
    </nav>

    <!-- Conteúdo principal -->
    <div id="main">

        <!-- HOME -->
        <header class="w3-container w3-center w3-padding-24">
            <img src="../Img/Enlatados.png" alt="Logo" class="w3-image" style="max-width:40%;">
            <h1 class="w3-text-black">Enlatados Juarez</h1>
            <h2 class="w3-text-blue">Painel do Usuário</h2>
              <h3 class="w3-text-black">Sistema de Cadastro de Curriculos</h3>
            <form action="../Controller/Logout.php" method="post">
                <button type="submit" class="w3-button w3-red w3-round-large w3-padding-large">
                    <i class="fa fa-sign-out"></i> Sair
                </button>
            </form>
        </header>

        <!-- DADOS PESSOAIS -->
        <div id="dadosPessoaisCard" class="w3-card">
            <div class="section-title">
                <h3><i class="fa fa-user"></i> Dados Pessoais</h3>
            </div>
            <div class="section-body">
                <form action="../Controller/Navegacao.php" method="post">
                    <input type="hidden" name="nome_form" value="frmdadospessoais">
                    <input type="hidden" name="txtID" value="<?php echo $usuario->getID(); ?>">
                    <label>Nome:</label>
                    <input class="w3-input w3-border" name="txtNome" value="<?php echo $usuario->getNome(); ?>">
                    <label>Data Nascimento:</label>
                    <input class="w3-input w3-border" type="date" name="txtData" value="<?php echo $usuario->getDataNascimento(); ?>">
                    <label>CPF:</label>
                    <input class="w3-input w3-border" name="txtCPF" value="<?php echo $usuario->getCPF(); ?>">
                    <label>Email:</label>
                    <input class="w3-input w3-border" name="txtEmail" value="<?php echo $usuario->getEmail(); ?>">
                    <div class="w3-center">
                        <button class="w3-button w3-green w3-round-large">Salvar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FORMAÇÃO ACADÊMICA -->
        <div id="formacaoCard" class="w3-card">
            <div class="section-title">
                <h3><i class="fa fa-mortar-board"></i> Formação Acadêmica</h3>
            </div>
            <div class="section-body">
                <form action="../Controller/Navegacao.php" method="post">
                    <input type="hidden" name="nome_form" value="formacaoacademica">
                    <input type="hidden" name="idusuario" value="<?php echo $idusuario; ?>">
                    <label>Início</label>
                    <input class="w3-input w3-border" type="date" name="txtInicioFA">
                    <label>Fim</label>
                    <input class="w3-input w3-border" type="date" name="txtFimFA">
                    <label>Descrição / Curso</label>
                    <textarea class="w3-input w3-border" name="txtDescFA"></textarea>
                    <button class="w3-button w3-green w3-round-large">Salvar</button>
                </form>

                <h4 class="w3-margin-top">Registros:</h4>
                <?php while ($f = $formacoes->fetch_assoc()) { ?>
                    <div class="w3-panel w3-border w3-round-large w3-light-grey">
                        <b>Curso:</b> <?php echo $f['descricao']; ?><br>
                        <b>Período:</b> <?php echo $f['inicio'] . " a " . $f['fim']; ?><br>
                        <form action="../Controller/Navegacao.php" method="post" style="display:inline;">
                            <input type="hidden" name="acao" value="excluirformacao">
                            <input type="hidden" name="idformacaoAcademica" value="<?php echo $f['idformacaoAcademica']; ?>">
                            <button class="w3-button w3-red w3-round-large action-btn">Excluir</button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- OUTRAS FORMAÇÕES -->
        <div id="outrasFormacoesCard" class="w3-card">
            <div class="section-title">
                <h3><i class="fa fa-graduation-cap"></i> Outras Formações</h3>
            </div>
            <div class="section-body">
                <form action="../Controller/Navegacao.php" method="post">
                    <input type="hidden" name="nome_form" value="outrasformacoes">
                    <input type="hidden" name="idusuario" value="<?php echo $idusuario; ?>">
                    <label>Início</label>
                    <input class="w3-input w3-border" type="date" name="txtInicioOF">
                    <label>Fim</label>
                    <input class="w3-input w3-border" type="date" name="txtFimOF">
                    <label>Descrição</label>
                    <textarea class="w3-input w3-border" name="txtDescOF"></textarea>
                    <button class="w3-button w3-green w3-round-large">Salvar</button>
                </form>

                <h4 class="w3-margin-top">Registros:</h4>
                <?php while ($o = $outras->fetch_assoc()) { ?>
                    <div class="w3-panel w3-border w3-round-large w3-light-grey">
                        <b>Descrição:</b> <?php echo $o['descricao']; ?><br>
                        <b>Período:</b> <?php echo $o['inicio'] . " a " . $o['fim']; ?><br>
                        <form action="../Controller/Navegacao.php" method="post" style="display:inline;">
                            <input type="hidden" name="acao" value="excluiroutras">
                            <input type="hidden" name="idoutrasformacoes" value="<?php echo $o['idoutrasformacoes']; ?>">
                            <button class="w3-button w3-red w3-round-large action-btn">Excluir</button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- EXPERIÊNCIA PROFISSIONAL -->
        <div id="experienciaCard" class="w3-card">
            <div class="section-title">
                <h3><i class="fa fa-briefcase"></i> Experiência Profissional</h3>
            </div>
            <div class="section-body">
                <form action="../Controller/Navegacao.php" method="post">
                    <input type="hidden" name="nome_form" value="experienciaprofissional">
                    <input type="hidden" name="idusuario" value="<?php echo $idusuario; ?>">
                    <label>Empresa</label>
                    <input class="w3-input w3-border" name="txtEmpresaEP">
                    <label>Início</label>
                    <input class="w3-input w3-border" type="date" name="txtInicioEP">
                    <label>Fim</label>
                    <input class="w3-input w3-border" type="date" name="txtFimEP">
                    <label>Descrição</label>
                    <textarea class="w3-input w3-border" name="txtDescEP"></textarea>
                    <button class="w3-button w3-green w3-round-large">Salvar</button>
                </form>

                <h4 class="w3-margin-top">Registros:</h4>
                <?php while ($e = $experiencias->fetch_assoc()) { ?>
                    <div class="w3-panel w3-border w3-round-large w3-light-grey">
                        <b>Empresa:</b> <?php echo $e['empresa']; ?><br>
                        <b>Período:</b> <?php echo $e['inicio'] . " a " . $e['fim']; ?><br>
                        <b>Descrição:</b> <?php echo $e['descricao']; ?><br>
                        <form action="../Controller/Navegacao.php" method="post" style="display:inline;">
                            <input type="hidden" name="acao" value="excluirexperiencia">
                            <input type="hidden" name="idexperienciaprofissional" value="<?php echo $e['idexperienciaprofissional']; ?>">
                            <button class="w3-button w3-red w3-round-large action-btn">Excluir</button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>

    </div>

    <script>
        function scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    </script>

</body>
</html>
