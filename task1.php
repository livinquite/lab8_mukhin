<?php

class User {
    // Конструктор сразу создаёт и инициализирует свойства (PHP 8)
    public function __construct(
        private string $login,
        private string $password,
        private string $email
    ) {
        echo "✅ Объект создан: {$this->login}<br>";
    }

    public function showInfo(): void {
        // Маскируем пароль звёздочками для безопасности
        $maskedPass = str_repeat('*', strlen($this->password));
        echo "<b>Логин:</b> {$this->login}<br>";
        echo "<b>Пароль:</b> {$maskedPass}<br>";
        echo "<b>Email:</b> {$this->email}<br><br>";
    }

    public function __destruct() {
        echo "❌ Пользователь {$this->login} удалён из системы<br>";
    }
}

echo "--- Создание объектов ---<br>";
$user1 = new User("ivan_petrov", "supersecret123", "ivan@example.com");
$user1->showInfo();

$user2 = new User("anna_smith", "qwerty", "anna@example.com");
$user2->showInfo();

echo "--- Принудительное удаление первого пользователя ---<br>";
unset($user1); // Здесь сработает деструктор $user1

echo "--- Конец скрипта, оставшиеся объекты уничтожаются автоматически ---<br>";
// Здесь сработает деструктор $user2