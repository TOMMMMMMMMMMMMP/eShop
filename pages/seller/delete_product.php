<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../classes/Product.php';

$productObj = new Product();
$id         = intval($_GET['id'] ?? 0);
$product    = $productObj->getById($id);

if ($product && $product['seller_id'] == $_SESSION['user_id']) {
    // Delete image file if exists
    if ($product['image']) {
        $path = __DIR__ . '/../../images/' . $product['image'];
        if (file_exists($path)) unlink($path);
    }
    $productObj->delete($id);
    header('Location: /pages/seller/dashboard.php?success=Product+deleted!');
} else {
    header('Location: /pages/seller/dashboard.php');
}
exit;
