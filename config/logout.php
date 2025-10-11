<?php 
session_start();

if (isset($_SESSION["userFname"])){
    unset($_SESSION["userFname"]);
    session_destroy();
    header("Location: /homepage.php");
    exit();
}
?>