<?php
declare(strict_types=1);

class Developer extends Employee
{
    private const RATES = ['junior' => 1.0, 'middle' => 1.5, 'senior' => 2.0];

    public function __construct(string $name, float $baseSalary, string $passport, private string $level)
    {
        if (!isset(self::RATES[$level])) {
            throw new InvalidArgumentException("Неизвестный уровень: $level");
        }
        parent::__construct($name, $baseSalary, $passport);
    }

    public function getSalary(): float { return $this->baseSalary * self::RATES[$this->level]; }

}
