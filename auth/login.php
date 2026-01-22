<?php
session_start();

$users = json_decode(file_get_contents('users.json'), true) ?? [];

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    die('<p class="neon-text red">Некорректные данные!</p><a href="index.php">Назад</a>');
}

foreach ($users as $user) {
    if ($user['email'] === $email && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header('Location: dashboard.php');
        exit;
    }
}

echo '<p class="neon-text red">Неверный email или пароль!</p><a href="index.php">Попробовать снова</a>';
?>