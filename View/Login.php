<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enlatados Juarez - Login</title>

    <!-- Estilos -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body { background-color: #f2f2f2; font-family: "Montserrat", sans-serif; }
        .login-card { max-width: 380px; border-radius: 15px; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.2); padding: 30px; margin: 80px auto; }
        .w3-button { transition: 0.3s; }
        .w3-button:hover { opacity: 0.9; }
        .logo { display: block; margin: 0 auto 15px auto; width: 80%; }
        @media screen and (max-width: 600px) { .login-card { width: 90%; margin-top: 40px; } }
    </style>
</head>

<body>

<div class="login-card w3-animate-opacity">

    <!-- LOGO -->
    <div class="w3-center">
        <img src="../Img/Enlatados.png" alt="Enlatados Juarez" class="logo">
        <h3 class="w3-text-blue">Login</h3>
    </div>

    <!-- FORMULÁRIO -->
    <form action="../Controller/Navegacao.php" method="post">
        <!-- Campo oculto para identificar o formulário -->
        <input type="hidden" name="nome_form" id="nome_form" value="frmLogin">

        <!-- Campo CPF -->
        <div class="w3-section">
            <label><b>CPF</b></label>
            <div class="w3-row">
                <div class="w3-col" style="width:10%">
                    <i class="fa fa-user w3-xlarge w3-text-blue"></i>
                </div>
                <div class="w3-rest">
                    <input class="w3-input w3-border w3-round-large" 
                           name="txtLogin" 
                           type="text" 
                           placeholder="ex: 33333333333"
                           required>
                </div>
            </div>
        </div>

        <!-- Campo Senha -->
        <div class="w3-section">
            <label><b>Senha</b></label>
            <div class="w3-row">
                <div class="w3-col" style="width:10%">
                    <i class="fa fa-lock w3-xlarge w3-text-blue"></i>
                </div>
                <div class="w3-rest">
                    <input class="w3-input w3-border w3-round-large" 
                           name="txtSenha" 
                           id="txtSenha"
                           type="password" 
                           placeholder="Digite sua senha"
                           required>
                </div>
            </div>
            <div class="w3-right-align w3-small w3-margin-top">
                <input type="checkbox" onclick="mostrarSenha()"> Mostrar senha
            </div>
        </div>

        <!-- Botões -->
        <div class="w3-section">
            <!-- Botão de Login -->
            <button type="submit" 
                    name="btnLogin" 
                    class="w3-button w3-blue w3-round-large w3-padding w3-block"
                    onclick="document.getElementById('nome_form').value='frmLogin'">
                <i class="fa fa-sign-in"></i> Entrar
            </button>

            <!-- Botão de Primeiro Acesso -->
            <button type="submit" 
                    name="btnPrimeiroAcesso" 
                    class="w3-button w3-border w3-round-large w3-padding w3-block w3-margin-top"
                    style="color:#0073e6; border-color:#0073e6;"
                    onclick="document.getElementById('nome_form').value='frmPrimeiroAcesso'">
                <i class="fa fa-user-plus"></i> Primeiro Acesso?
            </button>

            <!-- Login de Administrador -->
            <button type="button"
                    onclick="window.location.href='ADMLogin.php'"
                    class="w3-button w3-blue w3-round-large w3-padding w3-block w3-margin-top"
                    style="background-color:#004a99;">
                <i class="fa fa-user-secret"></i> Login como Administrador
            </button>
        </div>
    </form>
</div>

<script>
    function mostrarSenha() {
        const senha = document.getElementById("txtSenha");
        senha.type = senha.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
