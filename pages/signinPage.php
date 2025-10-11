<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/style1.css">
        <style>
            .left-image{
                width: 50%;
                height:100dvh;
                background-image: url("../images/loginimg.png");
                background-repeat: no-repeat;
                background-size: cover;
            }
        </style>
    </head>
<body>
    <section style="display:flex;align-items:center;">
        <div class="left-image"></div>
        <div class="login-form">
            <h1 class="big-text">¡Bienvenido de nuevo!</h1>
            <form action="../config/login.php" method="POST">
                <label>Correo electrónico</label>
                <input type="email" placeholder="email" name="email" required>
                <label>Contraseña</label>
                <input type="password" placeholder="password" name="password" required>
                <p>¿No tienes cuenta? <span><a href="SignUpPage.php">Regístrate</a></span></p>
                <input class="log-btn" type="submit" name="login" value="Iniciar sesión">
            </form>
        </div>
    </section>
</body>
</html>
