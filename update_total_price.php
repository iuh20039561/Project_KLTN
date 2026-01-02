<?php
session_start();
if (isset($_POST['total_price'])) {
    $_SESSION['total_price'] = $_POST['total_price'];
}
?>