<?php
while ($row = $result->fetch_assoc()) {
    // Определяем таблицу источника
    $table_name = 'products'; // по умолчанию
    
    // Проверяем, из какой таблицы данные (можно добавить логику определения)
    // Пока будем передавать через скрытое поле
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
?>