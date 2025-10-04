<?php
session_start();

// Инициализация корзины, если её нет
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Получаем данные товара
$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$product_image = $_POST['product_image'];
$product_table = $_POST['product_table']; // Добавляем таблицу

// Создаем уникальный идентификатор товара
$unique_id = $product_table . '_' . $product_id;

// Проверяем, есть ли товар уже в корзине
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['unique_id'] == $unique_id) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

// Если товара нет в корзине, добавляем его
if (!$found) {
    $_SESSION['cart'][] = [
        'unique_id' => $unique_id,
        'id' => $product_id,
        'name' => $product_name,
        'price' => $product_price,
        'image' => $product_image,
        'table' => $product_table,
        'quantity' => 1
    ];
}

// Перенаправляем обратно на предыдущую страницу
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
?>