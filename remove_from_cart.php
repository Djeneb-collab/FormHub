<?php
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($id) {
            return $item != $id;
        });
    }
}

header("Location: cart.php");
exit;
?>
