<?php
        echo '<footer>
			<div class="footer_content">
				<div class="footer_content_left">
					<div class="footer_content_left_text">
						<a href="">О компании</a><a href="">Прайс</a><a href="">Корпаративным клиентам</a>
						<a href="">Cтатьи</a><a href="">Оплата</a><a href="">Написать директору</a>
						<a href="">Отзывы</a><a href="">Доставка</a><a href="">Контакты</a>
						<a href="">Как заказать?</a><a href="">Возврат</a><a href="">Частые вопросы</a>
					</div>
					<div class="footer_seach">
						<form method="GET" action="market.php" class="search-form">
							<input type="text" name="search" placeholder="Поиск по каталогу" 
								   value="'.(isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '').'">
							<button type="submit" class="search">
								<img src="images/search-interface-symbol.png" alt="Поиск">
							</button>
						</form>
					</div>
				</div>
				<div class="footer_content_right">
					<p>Принимаем к оплате:</p>
					<div class="cards">
						<img src="images/paypal.png" alt="">
						<img src="images/cc-visa.png" alt="">
					</div>
					<p>По вопросам работы:</p>
					<a href="" class="footer_nomber">
						<img src="images/whatsapp.png" alt="">
					</a>
					<p>Мы в социальных сетех:</p>
					<div class="sosialweb">
						<a href="" class="footer_nomber">
							<img src="images/free-icon-message-15047438.png" alt="">
							<p>ВКонтакте</p>
						</a>
						<a href="" class="footer_nomber">
							<img src="images/telegram.png" alt="">
							<p>Telegram</p>
						</a>
					</div>
					<a href=""><img class="footer_logo" src="images/b1b89d4f-8862-4997-b985-253caa876953-Photoroom.png"></a>
				</div>
			</div>
		</footer>
		<script src="script.js"></script>';
?>