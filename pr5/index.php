<?php
declare(strict_types=1);

spl_autoload_register(fn(string $c) => require __DIR__ . "/$c.php");

$staff = [
    new Employee('Олег', 50000, '4510123456'),
    new Manager('Анна', 80000, '4511654321', 4),
    new Developer('Иван', 70000, '4512111222', 'senior'),
];
$staff[0]->raiseSalary(10);

foreach ($staff as $e) {
    printf("%s | %s | до налога %.2f | после %.2f | %s\n",
        $e->name, $e::class, $e->getSalary(), $e->getNetSalary(), $e->getMaskedPassport());
}
print_r($staff[0]->getSalaryHistory());

echo $staff[0]->name, PHP_EOL;
