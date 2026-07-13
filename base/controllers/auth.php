<?php

if (isset($_GET['logout']) and $_GET['logout']  == 'yes') {
    logOut();
}

$userName = '';

if(($_SERVER['REQUEST_METHOD'] === 'POST') and isset($_POST['login'])){
	$login = trim($_POST['login']);
	$password = trim($_POST['password']);
        
	if($login != '' && $password != ''){
		$user = usersOne($login);

		if($user !== null && password_verify($password, $user['password'])){
			$token = substr(bin2hex(openssl_random_pseudo_bytes(128)), 0, 128);
			sessionsAdd($user['user_id'], $token);
			$_SESSION['token'] = $token;
			setcookie('token', $token, time() + 3600, BASE_URL);
			header('Location: ' . BASE_URL.'admin.php');
			exit();
		}
	}
}
else if (authGetUser()) {
    $userName = authGetUser()['login'];
}
