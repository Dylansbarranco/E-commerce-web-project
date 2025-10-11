<?php session_start() ;?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style1.css">
        <link rel="stylesheet" href="../assets/css/style.css">
        <script src="../assets/js/scripts.js"></script>
    </head>
    <body>
        <!-- Header -->
        <header>
            <div class="left">
                  <div class="logo">
                <!-- SVG Logo CELUFLASH con rayo y F destacada -->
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
                <nav>
                    <ul>
                        <li><a href="../homePage.php">Inicio</a></li>
                        <li><a href="shopPage.php">Tienda</a></li>
                        <li><a href="brandsPage.php">Marcas</a></li>
                    </ul>
                </nav>
            </div>
            <div class="icons">
                <div class="icon"><a href="../config/login.php"><img src="../images/profile.svg" height="25px"/></a></div>
                <div class="icon"><a href="cartPage.php"><img src="../images/cart.svg" height="25px"/></a></div>
                <div class='logout-btn'><a href="../config/logout.php">Cerrar sesión</a></div>
            </div>
        </header>
        <!-- ---------------------------------------------------------------------------------------------------- -->


        <section class="container">
            <div class="top">
                <h1 class="cart-title" style="margin-right:35%;">Perfil</h1>
                <?php
                $userFname = isset($_SESSION["userFname"]) ? $_SESSION["userFname"] : '';
                echo "<h1 class='cart-title'>Welcome Back " . htmlspecialchars($userFname) . "!</h1>" ;
                ?>
            </div>
            <hr>
            <div>
                <h2 class="medium-text">Información personal</h2>
                <!-- Información personal del usuario --------------->
                <div class="personal-info">
                    <div class="info">
                        <h4>Nombre :</h4>
                        <h4>Correo :</h4>
                        <h4>Teléfono :</h4>
                        <h4>Dirección por defecto :</h4>
                    </div>
                    <div class="info-details">
                        <?php
                            $userFname = isset($_SESSION["userFname"]) ? $_SESSION["userFname"] : '';
                            $userLname = isset($_SESSION["userLname"]) ? $_SESSION["userLname"] : '';
                            $email = isset($_SESSION["email"]) ? $_SESSION["email"] : '';
                            $phone = isset($_SESSION["phone"]) ? $_SESSION["phone"] : '';
                            $address = isset($_SESSION["address"]) ? $_SESSION["address"] : '';
                            echo "<h3>" . htmlspecialchars($userFname . ' ' . $userLname) . "</h3>" ;
                            echo "<h3>" . htmlspecialchars($email) . "</h3>" ;
                            echo "<h3>" . htmlspecialchars($phone) . "</h3>" ;
                            echo "<h3>" . htmlspecialchars($address) . "</h3>" ;
                        ?>
                    </div>
                </div>
            </div>
            <!-- ---------------------------------------------------------------------------- -->
            
            <!-- Tabla que muestra todas las compras anteriores del usuario -->
            <div class="past-purshase">
                <h2 class="medium-text">Pedidos anteriores:</h2>
                <table width="100%">
                    <thead>
                        <tr>
                            <td></td>
                            <td>Producto</td>
                            <td>Cant.</td>
                            <td>Total</td>
                            <td>Fecha</td>
                        <?php
                        if (!isset($_SESSION["ClientID"])) {
                            $_SESSION["ClientID"] = null;
                        }
                        $clientID = $_SESSION["ClientID"];
                        include "../loaders/profilePastOrdersLoader.php";
                        ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php include "../loaders/profilePastOrdersLoader.php"; ?>
                    </tbody>
                </table>
            </div>
            <!-- --------------------------------------------------------------------------------------- -->
        </section>

        <?php include "../includes/footer.php" ?>
</body>
</html>