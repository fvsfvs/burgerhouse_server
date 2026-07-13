<?php


function authGetUser() {
    $user = null;

    if (isset($_SESSION['token'])) {
        $token = $_SESSION['token'];
    }
    else if (isset($_COOKIE['token'])) {
        $token = $_COOKIE['token'];
    } 
    else {
        $token = null;
    } 

    if($token !== null){
        $session = sessionsOne($token);

        if($session !== null){
            $user = usersById($session['user_id']);
        }
        if($user === null){
            unset($_SESSION['token']);
            setcookie('token', '', time() - 1, BASE_URL);
        }
    }

    return $user;
}

function logOut(){
    if ($_SESSION['token']){
        unset($_SESSION['token']);
        setcookie('token', '', time() - 1, BASE_URL);
    }
    header('Location: '.BASE_URL);
}



function sessionsAdd($userId, $token) {
    $params = ['uid' => $userId, 'token' => $token];
    $sql = "INSERT sessions (user_id, token) VALUES (:uid, :token)";
    dbQuery($sql, $params);
    return true;
}

function sessionsOne($token) {
    $sql = "SELECT * FROM sessions WHERE token=:token";
    $query = dbQuery($sql, ['token' => $token]);
    $session = $query->fetch();
    return $session == false ? null : $session;
}

function usersById($id) {
    $sql = "SELECT user_id, login FROM users WHERE user_id=:id";
    $query = dbQuery($sql, ['id' => $id]);
    $user = $query->fetch();
    return $user === false ? null : $user;
}

function usersOne($login) {
    $sql = "SELECT user_id,password FROM users WHERE login=:login";
    $query = dbQuery($sql, ['login' => $login]);
    $user = $query->fetch();
    return $user === false ? null : $user;
}
