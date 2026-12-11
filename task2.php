<?php

class Cart {
    private array $items;

    public function __construct(array $initialItems = []) {
        $this->items = $initialItems;
        echo "🛒 Корзина создана.<br>";
    }

    public function addItem(string $name, float $price): void {
        // Бонус (*): защита от отрицательной цены
        if ($price < 0) {
            throw new InvalidArgumentException("Цена не может быть отрицательной!");
        }
        $this->items[$name] = $price;
        echo "➕ Добавлен: $name ($price руб.)<br>";
    }

    public function removeItem(string $name): void {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
            echo "➖ Удалён: $name<br>";
        } else {
            echo "⚠️ Товар '$name' не найден в корзине.<br>";
        }
    }

    public function getTotal(): float {
        return array_sum($this->items);
    }

    public function __destruct() {
        $count = count($this->items);
        $total = $this->getTotal();
        echo "🏁 Корзина закрыта. Товаров: $count, сумма: $total руб.<br>";
    }
}

echo "--- Работа с корзиной ---<br>";
$cart = new Cart(["Хлеб" => 50.0]);
$cart->addItem("Молоко", 80.5);
$cart->addItem("Сыр", 300.0);
$cart->removeItem("Хлеб");

echo "<b>Итоговая сумма сейчас: </b>" . $cart->getTotal() . " руб.<br><br>";

echo "--- Проверка бонуса (отрицательная цена) ---<br>";
try {
    $cart->addItem("Бесплатный сыр", -10.0);
} catch (InvalidArgumentException $e) {
    echo "🚫 Ошибка: " . $e->getMessage() . "<br>";
}

echo "<br>--- Конец скрипта, вызов деструктора корзины ---<br>";
// Деструктор сработает здесь