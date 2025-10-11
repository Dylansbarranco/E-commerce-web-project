<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Celuflah</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/style1.css">
    </head>
    <body> 
        <?php session_start() ;?>
        <?php include "../includes/header.php" ?>

        <section class="container">
            <h1 class="cart-title">Finalizar compra</h1>
                        
        <div class="info-container">
            <div class="check-form">    
                <label class="formm-label">Número de tarjeta</label>
                <input type="text" class="formm" style ="width:95%" placeholder="XXXX - XXXX - XXXX - XXXX">
                <img class="visa-img" src="../assets/images/visaa.svg"  >
                <div style="display:flex">
                    <div style="width:50%">
                            <label class="formm-label">Fecha de expiración</label>
                            <input  style ="width:90%" type="date" class="formm" placeholder="MM/AA" required>
                        </div>
                        <div style="width:50%">
                            <label class="formm-label">CVC</label>
                            <input  style ="width:90%" type="text" class="formm" placeholder="CVC" required>
                        </div>
                    </div>    
                    <div style="display:flex ">
                        <div style="width:50%">
                            <label class="formm-label ">País</label>
                            <input type="text" class="formm" style ="width:90%" placeholder="Túnez" required>
                        </div>
                        <div style="width:50%">
                            <label class="formm-label">Código postal</label>
                            <input  style ="width:90%" type="number" class="formm" placeholder="9140" required>
                        </div>
                    </div>
                    <div>
                        <form method="POST" action="../config/orderManagement.php">
                            <input type="hidden" name="">
                            <button class="purchasing-btn" type="submit">Confirmar compra <img src="../assets/images/right-arrow.svg" color="white"></button>
                        </form>
                    </div>
                </div>
                <div class="cartt-summary">
                    <h2>Resumen del pedido</h2>
                    <hr>
                    <div class="sum">
                        <h5>Subtotal</h5>
                        <h4><?php echo $_SESSION['total-bd']?> DT</h4>
                    </div>
                    <div class="sum">
                        <h5>-<?php echo($_SESSION['per']>100)?0:$_SESSION['per']?>%</h5>
                        <div class="discount-price">-<?php echo $_SESSION['ds']?> DT</div>
                    </div>
                    <div class="sum">
                        <h5>Gastos de envío</h5>
                        <h4 >7 DT</h4>
                    </div>
                    <hr>
                    <div class="sum">
                        <h5>Total</h5>
                        <h4><?php echo $_SESSION['total']?> DT</h4>
                    </div>
                </div>
            </div>   
        </section>

        <?php include "../includes/footer.php" ?>
    </body>
