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
            <div class="content">
                <h2>Кофе</h2>
               
				<div class="search-results">
                    <?php
                    if (isset($_GET['search']) && !empty($_GET['search'])) {
                        $search = trim($_GET['search']);
                        
                        $db = new mysqli("localhost", "root", "", "register", 3306);
                        
                        $stmt = $db->prepare("
                            SELECT id, name, price, image_url FROM products WHERE name LIKE ?
                            UNION ALL
                            SELECT id, name, price, image_url FROM products1 WHERE name LIKE ?
                        ");
                        $searchParam = "%" . $search . "%";
                        $stmt->bind_param("ss", $searchParam, $searchParam);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            echo '<h3>Результаты поиска для: "'.htmlspecialchars($search).'"</h3>';
                            echo '<div class="slider" id="scrollContainer">';
                            
                            while ($row = $result->fetch_assoc()) {
                                echo '
                                <div class="slider_cards">
                                    <a href="product.php?id='.htmlspecialchars($row['id']).'">
                                        <img src="'.htmlspecialchars($row['image_url']).'" 
                                            alt="'.htmlspecialchars($row['name']).'"
                                            onerror="this.src=\'images/placeholder.jpg\'">
                                        
                                        <div class="product-content">
                                            <h3 class="product-name">'.htmlspecialchars($row['name']).'</h3>
                                            <p class="price">'.htmlspecialchars($row['price']).' ₽</p>
                                        </div>
                                    </a>
                                    
                                    <form method="post" action="php/add_to_cart.php" class="buy-form">
                                        <input type="hidden" name="product_id" value="'.htmlspecialchars($row['id']).'">
                                        <input type="hidden" name="product_name" value="'.htmlspecialchars($row['name']).'">
                                        <input type="hidden" name="product_price" value="'.htmlspecialchars($row['price']).'">
                                        <input type="hidden" name="product_image" value="'.htmlspecialchars($row['image_url']).'">
                                        <button type="submit" class="buy">
                                            <img src="images/shopping-cart.png" alt="">
                                            Купить
                                        </button>
                                    </form>
                                </div>';
                            }
                            
                            echo '</div>';
                        } else {
                            echo '<div class="no-results">
                                    <p>По запросу "'.htmlspecialchars($search).'" ничего не найдено.</p>
                                    <p>Попробуйте изменить поисковый запрос или посмотрите все товары в <a href="catalog.php">каталоге</a>.</p>
                                  </div>';
                        }
                        
                        $stmt->close();
                        $db->close();
                    } else {
                        // Если поиск не выполнен, показываем все товары или заглушку
                        echo '<div class="no-search">
                                <p>Введите поисковый запрос чтобы найти товары</p>
                                <p>Или посмотрите все товары в <a href="catalog.php">каталоге</a></p>
                              </div>';
                    }
                    ?>
                </div>
            </div>
			<?php
			include('FV/footer.php')
			?>
	</body>
</html>