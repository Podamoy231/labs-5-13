<?php
session_start();

// Проверка наличия корзины
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: ../buyMenu.php?error=empty_cart");
    exit();
}

// Подключение к базе данных
$conn = new mysqli("localhost", "root", "", "register", 3306);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Получение данных из формы
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email'] ?? '');
$phone = $conn->real_escape_string($_POST['phone']);

// Расчет общей суммы
$total = 0;
$cart_items = [];
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
    $cart_items[] = [
        'id' => $item['id'],
        'name' => $item['name'],
        'price' => $item['price'],
        'quantity' => $item['quantity']
    ];
}

// Сериализация содержимого корзины для хранения в базе
$cart_json = json_encode($cart_items);

// Подготовка и выполнение SQL запроса
$query = "INSERT INTO orders (customer_name, email, phone, total_amount, cart_items) 
          VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssds", $name, $email, $phone, $total, $cart_json);

if ($stmt->execute()) {
    // Очистка корзины после успешного заказа
    unset($_SESSION['cart']);
    header("Location: ../buyMenu.php?success=order_placed");
} else {
    header("Location: ../buyMenu.php?error=order_failed");
}

$stmt->close();
$conn->close();
?>