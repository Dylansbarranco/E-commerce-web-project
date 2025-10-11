<?php session_start(); ?>
<?php $cartCount = isset($_SESSION['cart_count']) ? (int)$_SESSION['cart_count'] : 0; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="./images/SetUpSprint.svg" type="image/icon type">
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
                    <li><a href="homePage.php">Inicio</a></li>
                    <li><a href="pages/shopPage.php">Tienda</a></li>
                    <li><a href="pages/brandsPage.php">Marcas</a></li>
                    <li><a href="pages/forum.php">Foro</a></li>
                </ul>
            </nav>
        </div>
        <div class="icons">
            <div class="icon"><a href="config/login.php"><img src="./images/profile.svg" height="25px"/></a></div>
            <div class="icon"><a href="pages/cartPage.php"><img src="./images/cart.svg" height="25px"/></a></div>
        </div>
    </header>
    <!-- ---------------------------------------------------------------------------------------------------- -->

    <!-- Hero section -->
    <section class="hero-section" style="background: none; display: flex; align-items: center; justify-content: center; min-height: 340px; position: relative;">
        <div style="position: absolute; inset: 0; z-index: 0; display: flex; align-items: center; justify-content: center; opacity: 0.18;">
            <!-- SVG Logo as background -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 260" width="1000" height="260" style="max-width: 100%; height: auto;">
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
              <text x="40" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">
                CELU
              </text>
              <text x="540" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">
                LASH
              </text>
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
        <div class="hero-left" style="position: relative; z-index: 1;">
            <h1 class="hero-text">TODO LO QUE NECESITAS<br>PARA TU TELÉFONO<br>ANDROID</h1>
            <a class="shop-btn" href="pages/shopPage.php">Comprar ahora</a>
        </div>
    </section>
    <!-- ------------------------------------------------------------------------------------------------------------------- -->
    
    <!-- Stats Section -->
    <section class="stats-section">
            <div>
                <p><span class="numbers" id="counter1"></span><span class="desc-number"><br>Marcas internacionales</span></p>
            </div>
            <div class="mid">
                <p><span class="numbers" id="counter2"></span><span class="desc-number"><br>Productos de alta calidad</span></p>
            </div>
            <div>
                <p><span class="numbers" id="counter3"></span><span class="desc-number"><br>Clientes satisfechos</span></p>
            </div>
    </section>
    <!-- ---------------------------------------------------------------------------------------------- -->
    
    
    <!-- brands Section -->
    <section class="brands-section" style="display: flex; flex-direction: column; align-items: center;">
        <div class="br1" style="display: flex; gap: 32px; justify-content: center; margin-bottom: 18px;">
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/xiaomi_logo.jpg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/sony_logo.png" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/Samsung_logo.svg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/motorola_logo.svg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
        </div>
        <div class="br1" style="display: flex; gap: 32px; justify-content: center;">
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/huawei_logo.jpg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/msi.svg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
            <div class="brand" style="width:120px; height:60px; display:flex; align-items:center; justify-content:center;">
                <img src="./images/lenovo.svg" style="max-width:100%; max-height:100%; object-fit:contain;"/>
            </div>
        </div>
    </section>
    <!-- ------------------------------------------------------------------------------------------------------- -->
    <!-- background VIDEO  -->
    <section class="vbg">
        <video autoplay loop muted class="video-bg">
            <source src="./images/Video1.mp4" type="video/mp4">
        </video>
    </section>
    <!-- ------------------------------------------------------------------------------------------------------- -->
    
    
    <!-- Most selled Products section -->
    <section class="container">
        <div class="title">
            <h1 class="title-text">PRODUCTOS MÁS VENDIDOS</h1>
        </div>
        <div class="products-list">
            <ul>
                <?php 
                    require_once "includes/database.php";

                    $quer = "SELECT * FROM product WHERE ProductID IN (4,18,80,150,76)";
                    $stm = $connect->query($quer);
                    $result = $stm->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach($result as $row) {
                        // sanitize values before output
                        $id = isset($row['ProductID']) ? (int)$row['ProductID'] : 0;
                        $url = isset($row['ImageURL']) && $row['ImageURL'] !== '' ? htmlspecialchars($row['ImageURL'], ENT_QUOTES, 'UTF-8') : './images/placeholder.png';
                        $name = isset($row['ProductName']) ? htmlspecialchars($row['ProductName'], ENT_QUOTES, 'UTF-8') : 'Producto';
                        $oldPrice = isset($row['OldPrice']) ? htmlspecialchars($row['OldPrice'], ENT_QUOTES, 'UTF-8') : '';
                ?>
                        <!-- displaying product card -->
                        <li>
                            <a href="pages/productDetailPage.php?ID=<?php echo $id; ?>">
                                <div class="product-item">
                                    <div><img src="<?php echo $url; ?>" alt="<?php echo $name; ?>" class="prd-img"/></div>
                                    <p class="pr-name"><?php echo $name; ?></p>
                                    <img src="assets/images/rating.svg" alt="rating">
                                    <p class="pr-price"><?php echo $oldPrice; ?> DT</p>  
                                </div>
                            </a>
                        </li>
                <?php } ?>
                
                
            </ul>
        </div>

        <div class="btn-div">
            <button class="btn"><a href="">Ver todos</a></button>
        </div>
    </section>
    <!-- ------------------------------------------------------------------------------------------------------------ -->
    <!-- Feedbacks section -->
    <hr style="width: 90%;">
    <section class="container">
        <div class="title">
            <h1 class="title-text">NUESTROS CLIENTES SATISFECHOS</h1>
        </div>
        <div class="Feedbacks">
            <ul>
                <li>
                <div class="feedback">
                    <div><img src="./images/rating.png" alt="rating"/></div>
                    <div style="display: flex;align-items: center;">
                        <h3>Brahmi Saif eddin</h3>
                        <img src="./images/check.svg" alt="" height="20px"/>
                    </div>
                    <p>Como nuevo en reparación de teléfonos, al principio me sentí intimidado. Sin embargo, Celuflah hace todo sencillo: guías claras y soporte para elegir lo que necesitas.</p>
                </div>
                </li>
                <li><div class="feedback">
                    <div><img src="./images/rating.png" alt="rating"/></div>
                    <div style="display: flex;align-items: center;">
                        <h3>Chebbi Med Ayoub</h3>
                        <img src="./images/check.svg" alt="" height="20px"/>
                    </div>
                    <p>"Comprar repuestos y accesorios nunca fue tan fácil. Gran selección y navegación fluida para encontrar exactamente lo que necesitas para tu Android."</p>
                </div>
                </li>
                <li>
                <div class="feedback">
                    <div><img src="./images/rating.png" alt="rating"/></div>
                    <div style="display: flex;align-items: center;">
                        <h3>Nguira Mohamed</h3>
                        <img src="./images/check.svg" alt="" height="20px"/>
                    </div>
                    <p>Soy cliente de Celuflah desde hace tiempo. Además de una amplia oferta, el soporte técnico responde rápido y con soluciones claras.</p>
                </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-item">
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
                <p>Celuflah — Venta y soporte técnico para teléfonos Android.<br>Encuentra accesorios, repuestos y ayuda profesional para tu dispositivo.</p>
                <div class="socials"><a href="https://github.com/Dylansbarranco/E-commerce-web-project"><img src="./images/Social.svg" alt="socials"/></a></div>
            </div>
            <div class="footer-item">
                <p class="title">Empresa</p>
                <ul>
                    <li>Acerca de</li>
                    <li>Servicios</li>
                    <li>Cómo funciona</li>
                    <li>Empleo</li>
                </ul>
            </div>
            <div class="footer-item">
                <p class="title">Ayuda</p>
                <ul>
                    <li>Soporte al Cliente</li>
                    <li>Detalles de Entrega</li>
                    <li>Términos y Condiciones</li>
                    <li>Política de Privacidad</li>
                </ul>
            </div>
            <div class="footer-item">
                <p class="title">FAQ</p>
                <ul>
                    <li>Cuenta</li>
                    <li>Gestionar Entregas</li>
                    <li>Pedidos</li>
                    <li>Pagos</li>
                </ul>
            </div>
        </div>
        <hr style="width: 90%;">
        <div class="flex-items">
            <p class="copyrights" >Celuflah © 2000-2025, Todos los derechos reservados</p>
            <div class="flex">
                <img src="./images/visa.svg" alt="visa"/>
            </div> 
        </div>
    </footer>
        <script src="assets/js/scripts.js" defer></script>
    </body>
    </html>