<?php
declare(strict_types=1);

spl_autoload_register(fn(string $c) => require __DIR__ . "/$c.php");

class TestManager extends Manager
{
    public function readPassport(): mixed { return $this->passport; }
}

class TestDeveloper extends Developer
{
    public function callValidate(): void { $this->validatePercent(5); }
}

$m = new TestManager('Анна', 80000, '4511654321', 1);
$d = new TestDeveloper('Иван', 70000, '4512111222', 'junior');

foreach ([
    'baseSalary снаружи' => fn() => $m->baseSalary,
    'calculateTax снаружи' => fn() => $m->calculateTax(100),
    'passport в наследнике Manager' => fn() => $m->readPassport(),
    'validatePercent в наследнике Developer' => fn() => $d->callValidate(),
] as $title => $action) {
    echo "$title: ";
    try {
        var_dump($action());
    } catch (Error $e) {
        echo $e->getMessage(), PHP_EOL;
    }
}
