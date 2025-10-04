<?php
session_start();

$login = $_POST['login'];
$passw = $_POST['password'];
try {
    $mysqli = new mysqli("localhost", "root", "", "register", 3306);
    
    // Проверяем подключение к базе данных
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
        if (password_verify($passw, $user['password'])) {
            // Создание сессии и переменных сессии
            $_SESSION['auth'] = true;
            $_SESSION['login'] = $user['login'];
            $_SESSION['success'] = "Вы успешно авторизовались!";
            header("Location: ../account.php");
            exit();
        } else {
            $_SESSION['error'] = "Неверный логин или пароль";
            header("Location: ../index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Пользователь с таким логином не найден";
        header("Location: ../index.php");
        exit();
    }
    
    $stmt->close();
    $mysqli->close();
} catch (Exception $ex) {
    $_SESSION['error'] = "Ошибка: " . $ex->getMessage();
    header("Location: ../index.php");
    exit();
}
?>