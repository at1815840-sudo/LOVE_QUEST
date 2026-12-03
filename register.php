<?php
// 1. Параметры подключения к базе данных (мы заполним их позже)
$host = 'localhost';       // Адрес сервера БД
$dbname = 'lovequest_db';  // Имя базы данных
$username = 'root';        // Логин БД
$password = '';            // Пароль БД

try {
    // Подключаемся к базе данных с помощью PDO (безопасный способ)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Проверяем, что форма была отправлена
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Получаем данные из формы и очищаем их от лишних пробелов
        $user_name = trim($_POST['name']);
        $user_email = trim($_POST['email']);
        $user_password = $_POST['password'];

        // 3. Проверяем, что поля не пустые
        if (empty($user_name) || empty($user_email) || empty($user_password)) {
            die("Пожалуйста, заполните все поля.");
        }

        // 4. Хешируем пароль (это очень важно для безопасности!)
        // Мы никогда не храним пароли в открытом виде
        $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

        // 5. Готовим SQL-запрос для вставки данных в таблицу users
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $pdo->prepare($sql);

        // Привязываем значения и выполняем запрос
        $stmt->execute([
            ':name' => $user_name,
            ':email' => $user_email,
            ':password' => $hashed_password
        ]);

        echo "Регистрация прошла успешно! Теперь вы можете войти.";
    }
} catch(PDOException $e) {
    // Если произошла ошибка, выводим ее (для отладки)
    echo "Ошибка подключения или запроса: " . $e->getMessage();
}
?>