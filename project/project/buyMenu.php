<?php
session_start();

$conn = new mysqli("localhost", "root", "", "register", 3306);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$user_data = [];
if (isset($_SESSION['auth']) && isset($_SESSION['login'])) {
    $login = $_SESSION['login'];
    $query = "SELECT u.* FROM users u 
              JOIN register r ON u.reg_id = r.reg_id 
              WHERE r.login = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Корзина</title>
    <link rel="stylesheet" href="style.css">
    <meta charset="utf-8">
</head>
<body>
    <?php
        include('FV/header.php');
        include('FV/autorisation.php');
    ?>
    <div class="content">
        <div class="buyMenu">
            <div class="buyMenu_product">
                <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="acc_profile_historys">
                            <div class="acc_profile_historys_group">
                                <img class="historys_img" src="<?php echo htmlspecialchars($item['image']); ?>">
                                <h3 class="historys_name"><?php echo htmlspecialchars($item['name']); ?></h3>
                              <div class="cart-item-controls">
    <form method="post" action="php/update_cart.php" class="quantity-form">
        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['id']); ?>">
        <button type="submit" name="action" value="decrease">-</button>
        <span class="quantity"><?php echo htmlspecialchars($item['quantity']); ?></span>
        <button type="submit" name="action" value="increase">+</button>
        <button type="submit" name="action" value="remove" class="remove-btn" 
                onclick="return confirm('Удалить товар?')">×</button>
    </form>
</div>
<h3 class="historys_name"><?php echo htmlspecialchars($item['price'] * $item['quantity']); ?> ₽</h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Ваша корзина пуста</p>
                <?php endif; ?>
            </div>
            <div class="buyMenu_summary">
                <h2>Корзина</h2>
                <div class="cart-summary">
                    <strong>Товары(<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</strong>
                    <p>
                        <?php
                            $total = 0;
                            if (isset($_SESSION['cart'])) {
                                foreach ($_SESSION['cart'] as $item) {
                                    $total += $item['price'] * $item['quantity'];
                                }
                            }
                            echo htmlspecialchars($total);
                        ?> ₽
                    </p>
                </div>
                <hr>
                <form class="buyMenu_form" action="php/checkout.php" method="post">
                    <input type="text" name="name" placeholder="Ваше имя" required
                           value="<?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?>">
                    <input type="email" name="email" placeholder="Email" 
                           value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                    <input type="tel" name="phone" placeholder="Номер телефона" required
                           value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                    <hr>
                    <input type="submit" class="buyMenu_form_submit" value="Купить">
                </form>
            </div>
        </div>
    </div>
    <?php
        include('FV/footer.php');
    ?>
</body>
</html>