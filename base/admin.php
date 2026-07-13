<?php

include_once('init.php');
if ($userName == '') {
    header('Location: '.BASE_URL);
}

?>

<!doctype html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Редактирование объектов</title>
		<link href="assets/styles.css" rel="stylesheet">
	</head>
	<body>
		<div class="menu">
			<form method="get" class = "form">
				<a href="<?=BASE_URL?>">Пользователь</a>
				<a href="?logout=yes">Выйти</a>
			</form>
		</div>
		<div class="content">
            <div class = 'mainform'>
            <form method='post' name = 'form-main' id = 'form-main'>
                <label>Заголовок</label>
                <textarea name = 'edit-title' class = 'edit-title' maxlength="128" cols = 50 rows = 3 disabled></textarea>
                <label>Описание</label>
                <textarea name = 'edit-description' class = 'edit-description' maxlength="256" cols = 50 rows = 6 disabled></textarea>
				<?=selectBuilder() ?>
                <input type = 'hidden' id = 'del-cb' name = 'del-cb' value = 0>
                <input type = hidden id = 'id-setter' name = 'id-setter' value = 0>
                <input type = 'Submit' name = 'send' value = "Отправить" disabled class = 'submit'>
            </form>
            </div>
			<?=showObjectsAdmin() ?>
			
		</div>
		<script src="assets/scripts.js"></script>
	</body>
</html>
<? 