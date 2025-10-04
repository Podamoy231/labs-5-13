<!DOCTYPE html>
<html>
	<?php
	session_start();
	?>
	<head>
		<title>Coffee Shop</title>
		<link rel="stylesheet" href="style.css">
		<meta charset="utf-8">
	</head>
	<body>
		<?php
			include('FV/header.php');
			include('FV/autorisation.php');
		?>		
		<main>
            <div class="banner"></div>
		</main>	
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error-message">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success-message">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
            <div class="messages-container">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="message error-message">
                    <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="message success-message">
                    <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="content">
			<h1>Кофе</h1>
			<div class="slider" id="scrollContainer">

			<?php
			$db = new mysqli("localhost", "root", "", "register", 3306);

			if ($db->connect_error) {
				die("Ошибка подключения: " . $db->connect_error);
			}

			$stmt = $db->prepare("SELECT id, name, price, image_url FROM products");
			$stmt->execute();
			$result = $stmt->get_result();

			// Временно переопределяем card.php для кофе
			while ($row = $result->fetch_assoc()) {
				echo '
				<div class="slider_cards">
					<a href="product.php?id='.htmlspecialchars($row['id']).'">
						<img src="'.htmlspecialchars($row['image_url']).'" 
						alt="'.htmlspecialchars($row['name']).'">
						<p>'.htmlspecialchars($row['name']).'</p>
						<p class="price">'.htmlspecialchars($row['price']).' ₽</p>
					</a>
					<form method="post" action="php/add_to_cart.php" class="buy-form">
						<input type="hidden" name="product_id" value="'.htmlspecialchars($row['id']).'">
						<input type="hidden" name="product_name" value="'.htmlspecialchars($row['name']).'">
						<input type="hidden" name="product_price" value="'.htmlspecialchars($row['price']).'">
						<input type="hidden" name="product_image" value="'.htmlspecialchars($row['image_url']).'">
						<input type="hidden" name="product_table" value="products">
						<button type="submit" class="buy"><img src="images/shopping-cart.png" alt="">Купить</button>
					</form>
				</div>';
			}

			$stmt->close();
			$db->close();
			?>

			</div>
        </div>
            
        <div class="content">
			<h1>Пирожные</h1>
			<div class="slider" id="scrollContainer">

			<?php
			$db = new mysqli("localhost", "root", "", "register", 3306);

			if ($db->connect_error) {
				die("Ошибка подключения: " . $db->connect_error);
			}

			$stmt = $db->prepare("SELECT id, name, price, image_url FROM products1");
			$stmt->execute();
			$result = $stmt->get_result();

			// Временно переопределяем card.php для пирожных
			while ($row = $result->fetch_assoc()) {
				echo '
				<div class="slider_cards">
					<a href="product.php?id='.htmlspecialchars($row['id']).'&table=products1">
						<img src="'.htmlspecialchars($row['image_url']).'" 
						alt="'.htmlspecialchars($row['name']).'">
						<p>'.htmlspecialchars($row['name']).'</p>
						<p class="price">'.htmlspecialchars($row['price']).' ₽</p>
					</a>
					<form method="post" action="php/add_to_cart.php" class="buy-form">
						<input type="hidden" name="product_id" value="'.htmlspecialchars($row['id']).'">
						<input type="hidden" name="product_name" value="'.htmlspecialchars($row['name']).'">
						<input type="hidden" name="product_price" value="'.htmlspecialchars($row['price']).'">
						<input type="hidden" name="product_image" value="'.htmlspecialchars($row['image_url']).'">
						<input type="hidden" name="product_table" value="products1">
						<button type="submit" class="buy"><img src="images/shopping-cart.png" alt="">Купить</button>
					</form>
				</div>';
			}

			$stmt->close();
			$db->close();
			?>

			</div>
        </div>
        
		<?php
			include('FV/footer.php');
		?>
	</body>
</html>