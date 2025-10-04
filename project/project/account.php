<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "register", 3306);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Получаем данные пользователя
$login = $_SESSION['login'];
$query = "SELECT u.* FROM users u 
          JOIN register r ON u.reg_id = r.reg_id 
          WHERE r.login = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

// Если профиль не найден, создаем пустой массив для избежания ошибок
if (!$user_data) {
    $user_data = [
        'last_name' => '',
        'first_name' => '',
        'middle_name' => '',
        'birth_date' => '',
        'city' => '',
        'phone' => '',
        'email' => ''
    ];
}

// Получаем историю заказов пользователя
$user_email = $user_data['email'] ?? '';
$user_phone = $user_data['phone'] ?? '';
$orders = [];

if (!empty($user_email) || !empty($user_phone)) {
    // Ищем заказы по email или телефону
    $order_query = "SELECT id, customer_name, email, phone, total_amount, cart_items, order_status, created_at 
                    FROM orders 
                    WHERE email = ? OR phone = ? 
                    ORDER BY created_at DESC";
    $order_stmt = $conn->prepare($order_query);
    $order_stmt->bind_param("ss", $user_email, $user_phone);
    $order_stmt->execute();
    $order_result = $order_stmt->get_result();
    
    while ($order = $order_result->fetch_assoc()) {
        // Декодируем JSON с товарами
        $cart_items = json_decode($order['cart_items'], true);
        $order['products'] = $cart_items;
        $orders[] = $order;
    }
    $order_stmt->close();
}

$stmt->close();
$conn->close();

// Функция для перевода статусов на русский
function translateStatus($status) {
    $statuses = [
        'pending' => 'Ожидает обработки',
        'processing' => 'В обработке',
        'completed' => 'Выполнен',
        'cancelled' => 'Отменен'
    ];
    return $statuses[$status] ?? $status;
}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Flowers</title>
		<link rel="stylesheet" href="style.css">
		<meta charset="utf-8">
	</head>
	<body>
		<?php
			include('FV/header.php');
			include('FV/autorisation.php');
		?>
        <div class="content_acc">
			<div class="contents">
				<div class="acc_menu">
					<a class="acc_menu_option" href="#" onclick="showSectionProfile()"><img src="images/user.png">Профиль</a>
					<a class="acc_menu_option" href="#" onclick="showSectionHistory()"><img src="images/list.png">История заказов</a>
					<a class="acc_menu_option" href="logout.php"><img src="images/exit.png">выход</a>
				</div>
				<div class="acc_main">
					<div id="profile" class="acc_profile">  
						<h2>Профиль</h2>
						<div class="acc_profile_bg">
							<p class="acc_profile_bg_p">Здравствуйте: 
								<?php 
								if (isset($_SESSION['auth'])) {
									echo htmlspecialchars($user_data['last_name'] . ' ' . $user_data['first_name'] . ' ' . $user_data['middle_name']);
								}
								?>
							</p>
							<p class="acc_profile_bg_pd">Дата следующего дня рождения: 
								<?php 
								if (isset($_SESSION['auth']) && !empty($user_data['birth_date'])) {
									echo htmlspecialchars($user_data['birth_date']);
								} else {
									echo 'Не указана';
								}
								?>
							</p>
						</div>
						<p class="contact_information">Контактная информация</p>
						<div class="acc_profile_contact">
							<div class="acc_profile_contacts">Город: 
								<?php 
								if (isset($_SESSION['auth']) && !empty($user_data['city'])) {
									echo htmlspecialchars($user_data['city']);
								} else {
									echo 'Не указан';
								}
								?>
							</div>
							<div class="acc_profile_contacts">Телефон: 
								<?php 
								if (isset($_SESSION['auth'])) {
									echo htmlspecialchars($user_data['phone'] ?? 'Не указан');
								}
								?>
							</div>
							<div class="acc_profile_contacts">Email: 
								<?php 
								if (isset($_SESSION['auth'])) {
									echo htmlspecialchars($user_data['email'] ?? 'Не указан');
								}
								?>
							</div>
							<div class="acc_profile_contacts">Логин: 
								<?php 
								if (isset($_SESSION['auth'])) {
									echo htmlspecialchars($_SESSION['login']);
								}
								?>
							</div>
						</div>
						<button onclick="showModalPar()" class="acc_profile_replase" id="ModalParButton">Изменить данные</button>
						<div class="acc_profile_rename_contact" id="ModalPar">
							<form action="php/save_profile.php" method="POST">
								<h2>Персональные данные</h2>
								<input type="text" name="last_name" class="acc_profile_rename personalInfo" placeholder="Фамилия *" 
									value="<?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?>" required>
								<input type="text" name="first_name" class="acc_profile_rename personalInfo" placeholder="Имя *" 
									value="<?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?>" required> 
								<input type="text" name="middle_name" class="acc_profile_rename personalInfo" placeholder="Отчество" 
									value="<?php echo htmlspecialchars($user_data['middle_name'] ?? ''); ?>"> 
								<input type="date" name="birth_date" class="acc_profile_rename personalInfo" 
									value="<?php echo htmlspecialchars($user_data['birth_date'] ?? ''); ?>">
								<h2>Контактная информация</h2>
								<input type="tel" name="phone" class="acc_profile_rename contact" placeholder="Номер телефона *" 
									value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" required>
								<input type="text" name="city" class="acc_profile_rename contact" placeholder="Город *" 
									value="<?php echo htmlspecialchars($user_data['city'] ?? ''); ?>" required>
								<input type="email" name="email" class="acc_profile_rename contact" placeholder="Email" 
									value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
								<input type="hidden" name="user_id">
								<input type="submit" class="acc_profile_rename submit" value="Сохранить">
								<input type="button" class="acc_profile_rename break" value="Отмена" onclick="hideModalPar()">
							</form>
						</div>
					</div>
				
					<div id="history" class="acc_profile_history" style="display: none;">
						<h2>История заказов</h2>
						<?php if (empty($orders)): ?>
							<div class="no-orders">
								<p>У вас пока нет заказов</p>
								<p><a href="catalog.php" class="btn">Перейти в каталог</a></p>
							</div>
						<?php else: ?>
							<?php foreach ($orders as $order): ?>
								<div class="order-item">
									<div class="order-header">
										<h3>Заказ #<?php echo $order['id']; ?></h3>
										<span class="order-date"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>
									</div>
									
									<div class="order-customer">
										<strong>Получатель:</strong> <?php echo htmlspecialchars($order['customer_name']); ?>
									</div>
									
									<div class="order-products">
										<strong>Состав заказа:</strong>
										<ul class="products-list">
											<?php foreach ($order['products'] as $product): ?>
												<li class="product-item">
													<span class="product-name"><?php echo htmlspecialchars($product['name']); ?></span>
													<span class="product-quantity">× <?php echo $product['quantity']; ?></span>
													<span class="product-price"><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
									
									<div class="order-details">
										<div class="order-total">
											<strong>Общая сумма:</strong> <?php echo number_format($order['total_amount'], 2, '.', ' '); ?> ₽
										</div>
										<div class="order-status">
											<strong>Статус:</strong> 
											<span class="status-<?php echo $order['order_status']; ?>">
												<?php echo translateStatus($order['order_status']); ?>
											</span>
										</div>
									</div>
									
									<div class="order-actions">
										<button class="btn reorder-btn" onclick="reorder(<?php echo $order['id']; ?>)">
											Заказать повторно
										</button>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
					
					<div id="birthdays" class="acc_profile_birsdays" style="display: none;">
						<h2>Дни рождения</h2>
						<form class="birsdays_form">
							<input type="text" placeholder="Имя" class="birsdays birsdays_name">
							<input type="date" class="birsdays birsdays_date">
							<input type="submit" value="Сохранить" class="birsdays birsdays_button">
						</form>
						<table class="birsday_table">
							<tr class="birsday_str">
								<td class="birsday_header">Имя</td>
								<td class="birsday_header">Дата</td>
							</tr>
							<tr>
								<td class="birsday_body"></td>
								<td class="birsday_body"></td>
							</tr>    
						</table>
					</div>
				</div>	
        	</div>
    	</div>
		<?php
			include('FV/footer.php');
		?>
		
		<script>
			function showSectionProfile() {
				document.getElementById('profile').style.display = 'block';
				document.getElementById('history').style.display = 'none';
				document.getElementById('birthdays').style.display = 'none';
			}
			
			function showSectionHistory() {
				document.getElementById('profile').style.display = 'none';
				document.getElementById('history').style.display = 'block';
				document.getElementById('birthdays').style.display = 'none';
			}
			
			function showSectionBirthdays() {
				document.getElementById('profile').style.display = 'none';
				document.getElementById('history').style.display = 'none';
				document.getElementById('birthdays').style.display = 'block';
			}
			
			function showModalPar() {
				document.getElementById('ModalPar').style.display = 'block';
			}
			
			function hideModalPar() {
				document.getElementById('ModalPar').style.display = 'none';
			}
			
			function reorder(orderId) {
				if (confirm('Добавить товары из этого заказа в корзину?')) {
					// Здесь будет код для повторного заказа
					fetch('php/reorder.php', {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
						},
						body: JSON.stringify({ order_id: orderId })
					})
					.then(response => response.json())
					.then(data => {
						if (data.success) {
							alert('Товары из заказа #' + orderId + ' добавлены в корзину');
							// Обновляем счетчик корзины, если он есть
							if (typeof updateCartCount === 'function') {
								updateCartCount();
							}
						} else {
							alert('Ошибка: ' + data.message);
						}
					})
					.catch(error => {
						console.error('Error:', error);
						alert('Произошла ошибка при добавлении в корзину');
					});
				}
			}
			
			// Показываем профиль по умолчанию
			document.addEventListener('DOMContentLoaded', function() {
				showSectionProfile();
			});
		</script>
	</body>
</html>