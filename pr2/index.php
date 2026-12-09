<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Shop\Helpers\PriceFormatter;
use Shop\Models\Customer;
use Shop\Models\Product;
use Shop\Services\Cart;

$cart = new Cart(new Customer('Мария', 'maria@example.com'));
$cart->add(new Product('Мышь', 750), 1);
$cart->add(new Product('Коврик', 250), 2);
$cart->add(new Product('Кабель', 125), 2);

echo 'Итого: ', PriceFormatter::format($cart->getTotal()), PHP_EOL;
