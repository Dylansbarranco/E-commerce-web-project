<?php 
// Incluir la conexión a la base de datos
include_once "../includes/database.php" ;

// productos por página
$prod_per_page = 16 ;

// obtener la página actual
if (isset($_GET["page"])) {
    $page = $_GET['page'];
} else $page=1;

// índice de inicio para la consulta LIMIT
$start_from = ($page-1)*$prod_per_page ;

// seleccionar productos (con paginación)
$quer = "SELECT * FROM product LIMIT $start_from , $prod_per_page";
$stm = $connect->query($quer) ;
$result = $stm->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row) { $url = $row["ImageURL"] ;?>
    <!-- mostrando la tarjeta de producto -->
    <li><a href="../pages/productDetailPage.php?ID=<?php echo"$row[ProductID]"?>" >
    <div class="product-item">
        <div><img src="<?php echo $url ?>" alt="product" class="prd-img"/></div>
        <p class="pr-name"><?php echo $row["ProductName"] ?></p>
        <img src="../images/rating.svg" alt="rating">
        <p class="pr-price"><?php echo $row["OldPrice"] ?> COP</p>  
    </div>
    </a></li>

<?php } ?>
