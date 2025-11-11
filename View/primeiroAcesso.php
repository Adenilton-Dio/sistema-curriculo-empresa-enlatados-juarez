<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeiro Acesso</title>

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { background-color: #0b0000ff; font-family: "Montserrat", sans-serif; }
        .form-card { width: 40%; min-width: 300px; padding: 10px; border-radius: 10px; }
        @media screen and (max-width: 768px) { .form-card { width: 90%; } }
    </style>
</head>
<body class="w3-white">

<form action="../Controller/Navegacao.php" method="post" 
      class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-display-middle form-card">

    <h2 class="w3-center">Primeiro Acesso</h2>

    <!-- Campo oculto para o Navegacao.php -->
    <input type="hidden" name="nome_form" value="frmCadastrarUsuario">

    <!-- Nome -->
    <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%">
            <i class="fa fa-user w3-xxlarge"></i>
        </div>
        <div class="w3-rest">
            <input class="w3-input w3-border w3-round-large" 
                   name="txtNome" type="text" placeholder="Nome Completo" required>
        </div>
    </div>

    <!-- CPF -->
    <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%">
            <i class="fa fa-id-card w3-xxlarge"></i>
        </div>
        <div class="w3-rest">
            <input class="w3-input w3-border w3-round-large" 
                   name="txtCPF" type="text" placeholder="CPF (11 números)" 
                   pattern="\d{11}" title="Digite 11 números" required>
        </div>
    </div>

    <!-- E-mail -->
    <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%">
            <i class="fa fa-envelope w3-xxlarge"></i>
        </div>
        <div class="w3-rest">
            <input class="w3-input w3-border w3-round-large" 
                   name="txtEmail" type="email" placeholder="E-mail" required>
        </div>
    </div>

    <!-- Senha -->
    <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%">
            <i class="fa fa-lock w3-xxlarge"></i>
        </div>
        <div class="w3-rest">
            <input class="w3-input w3-border w3-round-large" 
                   name="txtSenha" type="password" placeholder="Senha" minlength="4" required id="txtSenha">
        </div>
        <div class="w3-right-align w3-small w3-margin-top">
            <input type="checkbox" onclick="mostrarSenha()"> Mostrar senha
        </div>
    </div>

    <!-- Data de Nascimento -->
    <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%">
            <i class="fa fa-calendar w3-xxlarge"></i>
        </div>
        <div class="w3-rest">
            <input class="w3-input w3-border w3-round-large" 
                   name="txtDataNascimento" type="date" placeholder="Data de Nascimento" required>
        </div>
    </div>

    <!-- Botões -->
    <div class="w3-center w3-margin-top">
        <button name="btnCadastrar" 
                class="w3-button w3-blue w3-round-large w3-hover-green" 
                style="width: 90%;">
            <i class="fa fa-check"></i> Cadastrar
        </button>
    </div>

    <div class="w3-center w3-margin-top">
        <a href="login.php" 
           class="w3-button w3-small w3-round-large w3-border w3-hover-blue" 
           style="width: 90%;">
           <i class="fa fa-arrow-left"></i> Voltar para Login
        </a>
    </div>

</form>

<script>
function mostrarSenha() {
    const senha = document.getElementById("txtSenha");
    senha.type = senha.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
