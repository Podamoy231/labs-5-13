<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['auth'])) {
    die("Доступ запрещен. Пожалуйста, авторизуйтесь.");
}

$conn = new mysqli("localhost", "root", "", "register", 3306);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Проверка данных
$required = ['last_name', 'first_name', 'city', 'phone'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        $_SESSION['error'] = "Поле " . ucfirst(str_replace('_', ' ', $field)) . " обязательно для заполнения";
        header("Location: ../account.php");
        exit();
    }
}

// Получаем reg_id из таблицы register по логину
$login = $_SESSION['login'] ?? '';
$stmt = $conn->prepare("SELECT reg_id FROM register WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();
$reg_data = $result->fetch_assoc();
$reg_id = $reg_data['reg_id'] ?? null;

if (!$reg_id) {
    $_SESSION['error'] = "Ошибка: не найден соответствующий пользователь в системе";
    header("Location: ../account.php");
    exit();
}

// Подготовка данных
$last_name = $conn->real_escape_string($_POST['last_name']);
$first_name = $conn->real_escape_string($_POST['first_name']);
$middle_name = !empty($_POST['middle_name']) ? $conn->real_escape_string($_POST['middle_name']) : null;
$birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : null;
$city = $conn->real_escape_string($_POST['city']);
$phone = $conn->real_escape_string($_POST['phone']);
$email = !empty($_POST['email']) ? $conn->real_escape_string($_POST['email']) : null;

// Проверяем существование записи в users по reg_id
$check_sql = "SELECT id FROM users WHERE reg_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("i", $reg_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Обновляем данные
    $sql = "UPDATE users SET 
            last_name = ?, 
            first_name = ?, 
            middle_name = ?, 
            birth_date = ?, 
            city = ?, 
            phone = ?,
            email = ?
            WHERE reg_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $last_name, $first_name, $middle_name, $birth_date, $city, $phone, $email, $reg_id);
} else {
    // Создаем новую запись
    $sql = "INSERT INTO users 
            (reg_id, last_name, first_name, middle_name, birth_date, city, phone, email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssss", $reg_id, $last_name, $first_name, $middle_name, $birth_date, $city, $phone, $email);
}

if ($stmt->execute()) {
    $_SESSION['message'] = "Данные успешно сохранены!";
} else {
    $_SESSION['error'] = "Ошибка при сохранении: " . $stmt->error;
}

$stmt->close();
$conn->close();
header("Location: ../account.php");
exit();