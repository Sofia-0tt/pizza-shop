<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Sofia\PizzaLibrary\ItalianPizzaStore;

$store = new ItalianPizzaStore();

echo "--- Заказ Маргариты ---\n";
$store->orderPizza('margherita');

echo "\n--- Заказ Пепперони ---\n";
$store->orderPizza('pepperoni');

echo "\n--- Заказ Четырех сыров ---\n";
$store->orderPizza('four_cheese');