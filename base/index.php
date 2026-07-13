<?php

include_once('init.php');

?>

<!doctype html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Просмотр объектов</title>
		<link href="assets/styles.css" rel="stylesheet">
	</head>
	<body>
		<div class="menu">
			<?php if (empty($userName)): ?>
			<form method="post" class = "form">
				Логин: <input type="text" name = "login">
				Пароль: <input type="password" name = "password">
				<input type="submit" value="Войти">
			</form>
			<?php else: ?>
			<form method="get" class = "form">
				<a href="<?=BASE_URL?>admin.php">Админ</a>
				<a href="?logout=yes">Выйти</a>
			</form>
			<?php endif;?>
		</div>
		<div class="content">
			<?=showObjects(); ?>
		</div>
		<script src="assets/scripts.js"></script>
	</body>
</html>
<? 
