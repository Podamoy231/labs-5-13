<?php
echo'<header>';//<img src="images/search-interface-symbol.png" class="search" />

include("FV/menu_info_bg.php");

			echo '<div class="menu_main">
			<a href="index.php"><div class="logo"><img src="images/b1b89d4f-8862-4997-b985-253caa876953-Photoroom.png" alt=""></div></a>
			<h2>Лучшая кофейня в Барнауле</h2>
			<form action="market.php" method="get" class="menu_search">
				<input type="text" name="search" placeholder="Поиск по катологу" value="'.(isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '').'" />
				<button type="submit"><img src="images/search-interface-symbol.png" class="search" /></button>
			</form>
			<a href="buyMenu.php"><img class="icon" src="images/shopping-cart.png"></a>';

			if (!isset($_SESSION['auth']))
				echo '<a href="#" onclick="showModal()"><img class="icon" src="images/user.png"></a>';
			else
				echo '<a href="account.php"><img class="icon" src="images/user.png"></a>';

			echo '</div>
			<div class="menu_bottom_bg">


					</div>	
				</div>
			</div>';
?>