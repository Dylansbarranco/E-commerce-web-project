<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <script src="../assets/js/scripts.js"></script>
    </head>
    <body>

    <?php include "../includes/header.php" ?>

        <!-- TIENDA -->
        <section class="container main-shop">
            <!-- Filtrar productos -->
            <div class="filters-card">
                <div style="display:flex;justify-content:space-between;">
                    <h2 class="fliter-text">Filtros</h2>
                    <img src="../images/filter.svg">
                </div>
                <hr>
                <!-- filtros aplicados -->
                <div class="filter-detail">
                    <form action="" method="post">
                        <label class="main">TELEFONO
                            <input type="checkbox" checked>
                            <span class="checkbox-container"></span>
                        </label>
                    </form>
                </div>
                <!-- filtro de marca -->
                <h2 class="fliter-text">Marcas</h2>
                <hr>
                <div class="filter-detail">
                    <label class="main">SAMSUNG
                        <input type="checkbox">
                        <span class="checkbox-container"></span>
                    </label>
                    
                </div>
                <!-- filtro de categoría -->
                <h2 class="fliter-text">Categorías</h2>
                <hr>
                <div class="filter-detail">
                    <?php 
                        include_once "../includes/database.php" ;
                        $query = "SELECT DISTINCT Category FROM Product";

                        $stmt = $connect->prepare($query);
                        $stmt->execute();
                        
                        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    ?>
                    <form action="" method="post">

                        <?php 
                            foreach ($categories as $category) {
                                echo "<label class='main'>".$category['Category']."
                                <input type='checkbox'>
                                    <span class='checkbox-container'></span>
                                </label>";
                            }
                        ?>
                    </form>
                </div>
                
                
                <hr>
                <form>
                    <input class="filter-btn" value="Aplicar filtros" type="submit">
                </form>

            </div>

            <!-- Productos de la tienda -->
            <div class="shop-right">
                <div class="shop-products-list">
                    <div>
                        <h2 class="medium-title">Tienda</h2>
                    </div>
                    <ul>
                        <!-- cargando productos -->
                        <?php include "../loaders/shopProductLoader.php"; ?>
                    </ul>
                </div>
                <hr style="width: 90%;">

                <!-- Pie de página de las páginas -->
                <div class="page-footer">
                    <!-- botón anterior -->
                    <?php  
                        if (isset($_GET["page"])) {
                                $page = $_GET['page'];
                        } else $page=1;
                        if ($page>1) $page--;

                        echo"<a class='btn-p' href='shopPage.php?page=".$page."'>"; ?>
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:1dvw">
                                <img src="../images/left-arrow.svg"><div>Anterior</div>
                            </div>
                        </a>
                    <!-- mostrando elementos de página -->
                    <?php
                        $prod_per_page = 16 ;
                        $sql = "SELECT COUNT(ProductID) AS total FROM product";
                        $stm = $connect->query($sql) ;
                        $row = $stm->fetch(PDO::FETCH_ASSOC);
                                
                        $total_pages = ceil($row["total"] / $prod_per_page);
                        ?>
                        <div class="pages">
                            <?php
                             if (isset($_GET["page"])) {
                                $page = $_GET['page'];
                            } else $page=1;
                            if ($total_pages > 10) {
                                for ($i = 1; $i <= $total_pages; $i++) {
                                    // mostrar primeras 3, últimas 3 y las cercanas a la página actual
                                    if ($i <= 3 || $i > $total_pages - 3 ||($i >= $page-1 && $i <= $page + 1 && $page >= 4 && $page <= $total_pages - 3)) {
                                        echo "<a href='shopPage.php?page=" . $i . "'>";
                                        echo "<div" . (($i == $page) ? " class='curPage'" : " class='nrml-page'") . ">" . $i . "</div>";
                                        echo "</a> ";
                                    } else if ($i == 4 || $i == $total_pages - 3) {
                                        // puntos suspensivos para páginas omitidas
                                        echo "<span>...</span>";
                                    }
                                }
                            }else {
                                // mostrar todas las páginas si son menos de 10
                                for ($i=1;$i<=$total_pages;$i++){
                                    echo "<div class='page-item'>".$i."</div>" ;
                                } 
                            }
                            ?>
                        </div>
                    <!-- botón siguiente -->
                    <?php  
                    if (isset($_GET["page"])) {
                            $page = $_GET['page'];
                        } else $page=1;
                    if ($page<$total_pages) $page++;
                    echo"<a class='btn-p' href='shopPage.php?page=".$page."'>"; ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:1dvw">
                            <div>Siguiente</div><img src="../images/right-arrow.svg"> 
                        </div>  
                    </a>
                </div>
            </div>
        </section>

        <?php include "../includes/footer.php" ?>
</body>
</html>