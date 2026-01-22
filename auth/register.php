<?php
$users = json_decode(file_get_contents('users.json'), true) ?? [];

$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$name || !$email || !$password || strlen($password) < 6) {
    die('<p class="neon-text red">Все поля обязательны. Пароль — минимум 6 символов!</p><a href="index.php">Назад</a>');
}

// Проверка на дубликат email
foreach ($users as $user) {

    if ($user['email'] === $email) {
        die('<p class="neon-text red">Email уже зарегистрирован!</p><a href="index.php">Назад</a>');
    }
}

// Сохранение нового пользователя
$newUser = [
    'id' => uniqid(),
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT)
];

$users[] = $newUser;
file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));


// Автовход после регистрации
session_start();
$_SESSION['user_id'] = $newUser['id'];
$_SESSION['name'] = $newUser['name'];

header('Location: dashboard.php');
exit;
?>
