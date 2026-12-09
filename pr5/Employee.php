<?php
declare(strict_types=1);

class Employee
{
    private array $salaryHistory = [];

    public function __construct(
        public string $name,
        protected float $baseSalary,
        private string $passport,
    ) {}

    public function getSalary(): float { return $this->baseSalary; }

    public function raiseSalary(float $percent): void
    {
        $this->validatePercent($percent);
        $old = $this->baseSalary;
        $this->baseSalary *= 1 + $percent / 100;
        $this->salaryHistory[] = ['old' => $old, 'new' => $this->baseSalary, 'percent' => $percent];
    }

    final public function getMaskedPassport(): string
    {
        return '**** **' . substr($this->passport, -4);
    }

    public function getSalaryHistory(): array { return $this->salaryHistory; }

    public function getNetSalary(): float
    {
        return $this->getSalary() - $this->calculateTax($this->getSalary());
    }

    protected function calculateTax(float $amount): float { return $amount * 0.13; }

    private function validatePercent(float $p): void
    {
        if ($p < 1 || $p > 50) {
            throw new InvalidArgumentException('Процент должен быть от 1 до 50');
        }
    }
}
