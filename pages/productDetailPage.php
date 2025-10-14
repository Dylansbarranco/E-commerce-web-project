<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/style1.css">
    </head>
    <body>
        <!-- Header -->
        <?php include "../includes/header.php" ?>
        <section class="pr-main container">
            <?php 
                include "../includes/database.php" ;
                session_start();

                if (isset($_GET["ID"]) && is_numeric($_GET['ID'])){
                    $id = htmlspecialchars($_GET['ID']);
                    
                    $sql = "SELECT * FROM product WHERE ProductID = ?";
                    $stm = $connect->prepare($sql);
                    $stm->execute([$id]);

                    
                    $product = $stm->fetch(PDO::FETCH_ASSOC);
                }
            ?>
            <?php
                // Cree una fuente de imagen segura: acepte URL completas o rutas absolutas; de lo contrario, asuma que el archivo está en ../images/
                $imgSrc = 'https://previews.123rf.com/images/pavelstasevich/pavelstasevich1811/pavelstasevich181101028/112815904-no-image-available-icon-flat-vector-illustration.jpg';
                if (!empty($product['ImageURL'])) {
                    $url = $product['ImageURL'];
                    if (filter_var($url, FILTER_VALIDATE_URL) || strpos($url, '/') === 0) {
                        $imgSrc = $url;
                    } else {
                        $imgSrc = '../images/' . ltrim($url, '/');
                    }
                }
            ?>
            <div class="product-detail-img">
                <img src="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['ProductName'] ?? 'Product image', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="product-info">
                <h1 class="pr-name"><?php echo $product['ProductName'] ?></h1>
                <div class="rate">
                    <img src="../images/rating.svg" alt="" style="margin-right:30px;">
                    <div><?php echo $product['Rating']?></div>
                </div>

                <div class="pr-detail-price">
                    <?php
                    if ($product['SpecialPrice']!=0){
                            echo "<div style='display:flex'>";
                            echo"<div class='price-d'>".$product["SpecialPrice"]." COP</div>";
                            echo "<div class='price-bd'>".$product['OldPrice']." COP</div>";
                            echo"<div class='discount'><p>".$product['Discount']." COP</p></div>" ;
                            echo "</div>";
                        } else echo "<div class='price-d'>".$product['OldPrice']." COP</div>";

                    ?>
                </div>
                
                    <p class="product-description"><?php echo $product['Description'] ?></p>
                
                <hr>
                <div class="bot">
                    <div class="quantiy">
                        <button onclick="decreaseQuantity('Q') ;decreaseQuantity('realQ')">-</button>
                        <form action="../config/cartManagement.php" method='POST'>
                            <input type="text" id="Q" name="quantity" value="1" min="1" />
                            <input type="hidden" name="qua" value="1" min="1" />
                        </form>
                        <button onclick="increaseQuantity('Q') ;increaseQuantity('realQ')">+</button>
                    </div>
                    <form action="../config/cartManagement.php" method='POST'>
                        <input class="add-cart-btn" type="submit" name="add_to_cart" value="Add to Cart"/>
                        <input type="hidden" name='q' value="1" id="realQ">
                        <input type="hidden" name='productID' value="<?php echo $product['ProductID'] ?>">
                    </form>
                </div>
            </div>
        </section>
                        
        <?php 
            if (isset($_POST['quantity'])) echo "quantity set" ;
        ?>
        

        <?php include "../includes/footer.php" ?>
        <script src="../assets/js/script2.js"></script>
</body>
</html>