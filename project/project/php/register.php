<?php
session_start();

$passw = test_input($_POST['password1']);
$passw2 = test_input($_POST['password2']);
$login = test_input($_POST['login']);
$mysqli = new mysqli("localhost","root","","register",3306);

// Проверяем подключение
if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

// Используем подготовленные выражения для безопасности
$query = 'SELECT * FROM register WHERE login = ?';
$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!empty($user)) {
    $_SESSION['error'] = "Пользователь с таким логином уже существует";
    header("Location: ../index.php");
    exit();
} else {
    if ($passw == $passw2) {
        // Проверка минимальной длины пароля
        if (strlen($passw) < 6) {
            $_SESSION['error'] = "Пароль должен содержать минимум 6 символов";
            header("Location: ../index.php");
            exit();
        }
        
        $passw_hash = password_hash($passw, PASSWORD_BCRYPT);
        $query2 = 'INSERT INTO register(password, login) VALUES(?, ?)'; 
        $stmt2 = $mysqli->prepare($query2);
        $stmt2->bind_param("ss", $passw_hash, $login);
        
        if ($stmt2->execute()) {
            // Автоматически авторизуем пользователя после регистрации
            $_SESSION['auth'] = true;
            $_SESSION['login'] = $login;
            $_SESSION['success'] = "Пользователь успешно зарегистрирован!";
            header("Location: ../account.php");
            exit();
        } else {
            $_SESSION['error'] = "Ошибка при регистрации. Попробуйте еще раз";
            header("Location: ../index.php");
            exit();
        }
        $stmt2->close();
    } else {
        $_SESSION['error'] = "Пароли не совпадают";
        header("Location: ../index.php");
        exit();
    }
}

$stmt->close();
$mysqli->close();

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>