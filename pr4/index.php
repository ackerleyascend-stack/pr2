<?php
declare(strict_types=1);

require __DIR__ . '/QueryBuilder.php';

echo QueryBuilder::table('users')->select('id', 'name', 'email')
    ->where('age', '>=', 18)->where('city', '=', 'Москва')
    ->orderBy('name')->limit(10), PHP_EOL;
echo QueryBuilder::table('products'), PHP_EOL;
echo QueryBuilder::table('orders')->where('status', 'LIKE', 'new%')->orderBy('id', 'DESC'), PHP_EOL;
echo QueryBuilder::table('users')->whereCity('Москва'), PHP_EOL;

foreach ([
    fn() => QueryBuilder::table('t')->where('a', '<>', 1),
    fn() => QueryBuilder::table('t')->orderBy('a', 'UP'),
    fn() => QueryBuilder::table('t')->limit(0),
] as $bad) {
    try {
        $bad();
    } catch (InvalidArgumentException $e) {
        echo 'Ошибка: ', $e->getMessage(), PHP_EOL;
    }
}
