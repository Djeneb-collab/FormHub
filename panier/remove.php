<?php
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    if (isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array_filter($_SESSION['panier'], function($item) use ($id) {
            return $item != $id;
        });
    }
}

header("Location: index.php");
exit;
