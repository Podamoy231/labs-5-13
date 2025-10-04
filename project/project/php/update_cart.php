<?php
session_start();

$product_id = $_POST['product_id'];
$action = $_POST['action'];

// Находим товар по обычному ID (для обратной совместимости)
foreach ($_SESSION['cart'] as $index => &$item) {
    if ($item['id'] == $product_id) {
        if ($action == 'increase') {
            $item['quantity'] += 1;
        } elseif ($action == 'decrease' && $item['quantity'] > 1) {
            $item['quantity'] -= 1;
        } elseif ($action == 'remove') {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
        break;
    }
}

header('Location: ../buyMenu.php');
exit();
?>