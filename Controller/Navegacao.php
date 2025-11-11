<?php
session_start();

require_once "../Model/Usuario.php";
require_once "../Controller/UsuarioController.php";
require_once "../Model/FormacaoAcad.php";
require_once "../Controller/FormacaoController.php";
require_once "../Model/OutrasFormacoes.php";
require_once "../Controller/OutrasFormacoesController.php";
require_once "../Model/ExperienciaProfissional.php";
require_once "../Controller/ExperienciaController.php";

// Captura da ação de salvamento
$acao = $_POST['nome_form'] ?? $_GET['nome_form'] ?? '';

// Captura da ação de exclusão
$acaoExcluir = $_POST['acao'] ?? '';

// Normaliza string
$acao = trim(strtolower($acao));
$acaoExcluir = trim(strtolower($acaoExcluir));

// === AÇÕES DE EXCLUSÃO ===
switch ($acaoExcluir) {
    case 'excluirformacao':
        $formCtrl = new FormacaoController();
        $id = $_POST['idformacaoAcademica'] ?? '';
        if ($formCtrl->excluir($id)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao excluir Formação Acadêmica.</h3>";
        }
        break;

    case 'excluiroutras':
        $outrasCtrl = new OutrasFormacoesController();
        $id = $_POST['idoutrasformacoes'] ?? '';
        if ($outrasCtrl->excluir($id)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao excluir Outras Formações.</h3>";
        }
        break;

    case 'excluirexperiencia':
        $expCtrl = new ExperienciaController();
        $id = $_POST['idexperienciaprofissional'] ?? '';
        if ($expCtrl->excluir($id)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao excluir Experiência Profissional.</h3>";
        }
        break;
}

// === AÇÕES DE SALVAMENTO / FORMULÁRIOS ===
switch ($acao) {

    // === LOGIN DO USUÁRIO ===
    case 'frmlogin':
    case 'login':
        $login = $_POST['txtLogin'] ?? '';
        $senha = $_POST['txtSenha'] ?? '';

        if (empty($login) || empty($senha)) {
            echo "<h3 style='color:red; text-align:center;'>Preencha CPF e senha.</h3>";
            exit;
        }

        $usuarioCtrl = new UsuarioController();
        $usuario = $usuarioCtrl->login($login, $senha);

        if ($usuario) {
            $_SESSION['Usuario'] = serialize($usuario);
            if (method_exists($usuario, 'getTipo') && $usuario->getTipo() === 'ADM') {
                header("Location: ../View/ADMPrincipal.php");
            } else {
                header("Location: ../View/principal.php");
            }
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>CPF ou senha incorretos!</h3>";
        }
        break;

    // === PRIMEIRO ACESSO ===
    case 'frmprimeiroacesso':
        header("Location: ../View/PrimeiroAcesso.php");
        exit;

    // === CADASTRO DE USUÁRIO ===
    case 'frmcadastrarusuario':
        $nome = $_POST['txtNome'] ?? '';
        $cpf = $_POST['txtCPF'] ?? '';
        $email = $_POST['txtEmail'] ?? '';
        $senha = $_POST['txtSenha'] ?? '';
        $dataNascimento = $_POST['txtDataNascimento'] ?? '';

        $usuarioCtrl = new UsuarioController();
        $novoUsuario = $usuarioCtrl->cadastrar($nome, $cpf, $email, $senha, $dataNascimento);

        if ($novoUsuario) {
            header("Location: ../View/login.php?msg=Usuário criado com sucesso");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao cadastrar usuário. CPF ou e-mail já existem.</h3>";
        }
        break;

    // === DADOS PESSOAIS ===
    case 'frmdadospessoais':
        $usuarioCtrl = new UsuarioController();
        $id = $_POST['txtID'] ?? '';
        $nome = $_POST['txtNome'] ?? '';
        $cpf = $_POST['txtCPF'] ?? '';
        $email = $_POST['txtEmail'] ?? '';
        $dataNascimento = $_POST['txtData'] ?? '';

        if ($usuarioCtrl->atualizar($id, $nome, $cpf, $email, $dataNascimento)) {
            $_SESSION['Usuario'] = serialize($usuarioCtrl->buscarPorID($id));
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao atualizar dados pessoais.</h3>";
        }
        break;

    // === FORMAÇÃO ACADÊMICA ===
    case 'formacaoacademica':
        $formCtrl = new FormacaoController();
        $idusuario = $_POST['idusuario'] ?? '';
        $inicio = $_POST['txtInicioFA'] ?? '';
        $fim = $_POST['txtFimFA'] ?? '';
        $desc = $_POST['txtDescFA'] ?? '';

        if ($formCtrl->inserir($idusuario, $inicio, $fim, $desc)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao salvar Formação Acadêmica.</h3>";
        }
        break;

    // === OUTRAS FORMAÇÕES ===
    case 'outrasformacoes':
        $outrasCtrl = new OutrasFormacoesController();
        $idusuario = $_POST['idusuario'] ?? '';
        $inicio = $_POST['txtInicioOF'] ?? '';
        $fim = $_POST['txtFimOF'] ?? '';
        $desc = $_POST['txtDescOF'] ?? '';

        if ($outrasCtrl->inserir($idusuario, $inicio, $fim, $desc)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao salvar Outras Formações.</h3>";
        }
        break;

    // === EXPERIÊNCIA PROFISSIONAL ===
    case 'experienciaprofissional':
        $expCtrl = new ExperienciaController();
        $idusuario = $_POST['idusuario'] ?? '';
        $inicio = $_POST['txtInicioEP'] ?? '';
        $fim = $_POST['txtFimEP'] ?? '';
        $empresa = $_POST['txtEmpresaEP'] ?? '';
        $desc = $_POST['txtDescEP'] ?? '';

        if ($expCtrl->inserir($idusuario, $inicio, $fim, $empresa, $desc)) {
            header("Location: ../View/principal.php");
            exit;
        } else {
            echo "<h3 style='color:red; text-align:center;'>Erro ao salvar Experiência Profissional.</h3>";
        }
        break;

    // === AÇÃO DESCONHECIDA ===
    default:
        echo "<div style='max-width:700px;margin:30px auto;padding:20px;border:1px solid #ccc;border-radius:8px;font-family:Arial;'>"
           . "<h3 style='color:#c00;'>Ação desconhecida recebida: <code>" . htmlspecialchars($acao) . "</code></h3>"
           . "<p>Verifique se o campo <code>nome_form</code> e os botões do formulário estão corretos.</p>"
           . "</div>";
        break;
}
?>
