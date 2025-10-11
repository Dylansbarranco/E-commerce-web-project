<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/style1.css">
        <!-- Logo SVG -->
        <style>
            .celuflash-logo {
            display: block;
            margin: 0 auto;
            width: 180px;
            height: 47px;
            vertical-align: middle;
            }
            .left-image{
                width: 50%;
                height:100dvh;
                background-image: url("../images/loginimg.png");
                background-repeat: no-repeat;
                background-size: cover;
            }
        
        </style>
        <div class="celuflash-logo">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 260" width="180" height="47" style="vertical-align:middle;">
              <defs>
            <linearGradient id="boltGrad" x1="0" x2="1" y1="0" y2="1">
              <stop offset="0" stop-color="#00d4ff"/>
              <stop offset="0.5" stop-color="#00a8ff"/>
              <stop offset="1" stop-color="#004cff"/>
            </linearGradient>
            <filter id="softShadow" x="-50%" y="-50%" width="200%" height="200%">
              <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#000" flood-opacity="0.28"/>
            </filter>
              </defs>
              <text x="40" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">CELU</text>
              <!-- F destacada en azul -->
              <text x="540" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="url(#boltGrad)">F</text>
              <text x="620" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">LASH</text>
              <g filter="url(#softShadow)" transform="translate(360,18) scale(1.05)">
            <path d="M68 12 L28 117 L60 117 L12 240 L132 112 L92 112 L136 12 Z"
                  fill="url(#boltGrad)" stroke="#05224a" stroke-width="3" stroke-linejoin="round"/>
            <path d="M68 12 L55 40 L85 40 L58 104 L85 104 L45 200"
                  fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
              <text x="40" y="210" font-family="Montserrat, Arial, sans-serif" font-weight="500" font-size="18" fill="#374151">
            Accessories &amp; community — CELUFLASH
              </text>
            </svg>
        </div>
    </head>
<body>
    <section style="display:flex;align-items:center;">
        <div class="left-image"></div>
        <div class="login-form">
            <h1 class="big-text">Crear una cuenta</h1>

            <form action="../config/signup.php" method="POST">
                    <div style="display:flex;justify-content:space-between;gap:1dvw">
                        <div>
                            <label>Nombre</label>
                            <input type="text" placeholder="Nombre" name="firstname" required>
                        </div>
                        <div>
                            <label>Apellido</label>
                            <input type="text" placeholder="Apellido" name="lastname" required>
                        </div>  
                    </div> 
                    <div style="display:flex;justify-content:space-between;gap:1dvw">
                        <div>
                            <label>Correo electrónico</label>
                            <input type="email" placeholder="Correo" name="email" required>
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="tel" placeholder="Teléfono" name="phone" required>
                        </div>  
                    </div> 
                <label>Contraseña</label>
                <input type="password" placeholder="Contraseña" name="password" required>
                <input type="password" placeholder="Confirmar contraseña" name="confirmpassword" required>
                <p>Al registrarme acepto los <span><a href="https://www.termsofservicegenerator.net/live.php?token=wYC2mKAGfF6YJ32SmwZkk9HUDiTBVKuO">Términos y condiciones</a></span></p>
                <input class="log-btn" type="submit" name="signup" value="Registrar">
            </form>
        </div>
    </section>
</body>
</html>