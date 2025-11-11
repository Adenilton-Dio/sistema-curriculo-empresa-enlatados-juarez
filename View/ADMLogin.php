<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login do Administrador - Enlatados Juarez</title>

    <!-- Estilos -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #f2f2f2;
            font-family: "Montserrat", sans-serif;
        }

        .login-container {
            width: 350px;
            margin: 0 auto;
            margin-top: 6%;
            padding: 20px;
            border-radius: 12px;
        }

        .logo {
            display: block;
            margin: 0 auto 20px;
            width: 180px;
        }

        .w3-button {
            transition: 0.3s;
        }

        .w3-button:hover {
            opacity: 0.9;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: gray;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="w3-container w3-display-container">

        <form action="../Controller/ADMController.php" method="post"
              class="w3-card-4 w3-white w3-text-blue login-container w3-animate-top">

            <input type="hidden" name="nome_form" value="frmADMLogin">

            <img src="../Img/Enlatados.png" alt="Logo Enlatados Juarez" class="logo">

            <h2 class="w3-center">Login do Administrador</h2>

            <!-- Campo Login -->
            <div class="w3-row w3-section">
                <div class="w3-col" style="width:11%">
                    <i class="w3-xxlarge fa fa-user"></i>
                </div>
                <div class="w3-rest">
                    <input class="w3-input w3-border w3-round-large"
                           name="txtADMLogin"
                           type="text"
                           placeholder="Usuário (login)"
                           required>
                </div>
            </div>

            <!-- Campo Senha -->
            <div class="w3-row w3-section">
                <div class="w3-col" style="width:11%">
                    <i class="w3-xxlarge fa fa-lock"></i>
                </div>
                <div class="w3-rest">
                    <input class="w3-input w3-border w3-round-large"
                           name="txtADMSenha"
                           type="password"
                           placeholder="Senha"
                           required>
                </div>
            </div>

            <!-- Botão Entrar -->
            <div class="w3-center w3-section">
                <button type="submit" class="w3-button w3-blue w3-round-large w3-padding-large" style="width:100%;">
                    <i class="fa fa-sign-in"></i> Entrar
                </button>
            </div>

            <!-- Botão Voltar -->
            <div class="w3-center">
                <a href="login.php" class="w3-button w3-light-grey w3-round-large w3-small" style="width:100%;">
                    <i class="fa fa-arrow-left"></i> Voltar ao Login do Usuário
                </a>
            </div>

        </form>

        <p class="footer">© 2025 Enlatados Juarez - Acesso Administrativo</p>

    </div>

</body>
</html>
