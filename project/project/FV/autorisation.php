<?php
echo '<div id="authModal" class="autorisation_bg">
	<div class="autorisation">
		<div class="autorisation_login" id="login">
			<h2>Авторизация</h2>
			<p>Введи логин и пароль что-бы войти на сайт</p>
			<form method="post" action="php/login.php" class="form_register">
				<p><input name="login" id="loginInput" type="text" placeholder="Введи логин" required></p>
				<p><input name="password" type="password" placeholder="Введи пароль" required></p>
				<p><input type="submit" value="Войти"></p>
			</form>
		</div>
		<div class="autorisation_info" id="center">
			<button class="swich" id="swich" onclick="form_login()">&larr; Регистрироваться</button>
		</div>
		<div class="autorisation_register" id="register">
			<h2>Регистрация</h2>
			<p>Введи логин и пароль что-бы зарегистрироваться на сайте</p>
			<form method="post" action="php/register.php" class="form_register">
				<p><input name="login" id="loginInput" type="text" placeholder="Введи логин" required></p>
				<p><input name="password1" type="password" placeholder="Введи пароль" required></p>
				<p><input name="password2" type="password" placeholder="Повтор пароля" required></p>
				<p><input type="submit" value="Зарегистрироваться"></p>
			</form>
		</div>
		<span class="close-modal" onclick="closeModal()">&times;</span>
	</div>
</div>';
?>