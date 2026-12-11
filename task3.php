<?php

class Employee {
    public function __construct(
        protected string $name,
        protected float $salary
    ) {
        echo "👤 Сотрудник создан: {$this->name}<br>";
    }

    public function getInfo(): string {
        return "Сотрудник: {$this->name}, Зарплата: {$this->salary} руб.";
    }

    public function __destruct() {
        echo "👋 Сотрудник {$this->name} уволен.<br>";
    }
}

class Manager extends Employee {
    public function __construct(
        string $name,
        float $salary,
        private string $department
    ) {
        // Обязательно вызываем конструктор родителя, чтобы инициализировать $name и $salary
        parent::__construct($name, $salary);
        echo "👔 Менеджер назначен в отдел: {$this->department}<br>";
    }

    // Переопределяем метод, добавляя информацию об отделе
    public function getInfo(): string {
        return parent::getInfo() . ", Отдел: {$this->department}";
    }

    // Переопределяем деструктор
    public function __destruct() {
        echo "🚪 Менеджер {$this->name} освобождён от должности.<br>";
    }
}

echo "--- Создание персонала ---<br>";
$staff = [
    new Employee("Олег", 50000),
    new Manager("Елена", 90000, "Маркетинг"),
    new Employee("Дмитрий", 45000)
];

echo "<br><b>--- Информация о персонале (Демонстрация полиморфизма) ---</b><br>";
foreach ($staff as $person) {
    // PHP сам понимает, какой именно getInfo() вызвать для каждого объекта
    echo "• " . $person->getInfo() . "<br>";
}

echo "<br>--- Конец скрипта, вызов деструкторов в обратном порядке ---<br>";
// Деструкторы сработают здесь автоматически