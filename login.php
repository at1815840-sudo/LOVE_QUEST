<?php
// Настройки подключения к БД (позже мы их поменяем на реальные)
$host = 'localhost';
$dbname = 'lovequest_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Получаем данные из формы входа
        $user_email = trim($_POST['email']);
        $user_password = $_POST['password'];

        if (empty($user_email) || empty($user_password)) {
            die("Заполните все поля.");
        }

        // Ищем пользователя по email
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $user_email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Проверяем, найден ли пользователь и совпадает ли пароль
        if ($user && password_verify($user_password, $user['password'])) {
            // Успешный вход! (пока просто выводим сообщение)
            echo "Добро пожаловать, " . htmlspecialchars($user['name']) . "! Вы успешно вошли.";
            // Позже здесь мы добавим переход на главную страницу (index.html)
        } else {
            echo "Неверный email или пароль.";
        }
    }
} catch(PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>
