<?php
declare(strict_types=1);

class Student
{
    public const MIN_COURSE = 1;
    public const MAX_COURSE = 4;

    public static int $totalStudents = 0;
    public static string $university = 'Колледж информационных технологий';

    public ?string $email = null;
    public array $grades = [];
    public bool $isActive = true;
    private array $history = [];

    public function __construct(
        public readonly int $id,
        public string $lastName,
        public string $firstName,
        public int $course,
    ) {
        if ($course < self::MIN_COURSE || $course > self::MAX_COURSE) {
            throw new InvalidArgumentException("Недопустимый курс: $course");
        }
        self::$totalStudents++;
    }

    public function getAverage(): float
    {
        return $this->grades ? array_sum($this->grades) / count($this->grades) : 0.0;
    }

    public function __set(string $name, mixed $value): void
    {
        if (property_exists($this, $name)) {
            throw new Error("Нельзя изменить закрытое свойство $name");
        }
        $this->history[] = $name;
        echo "Предупреждение: свойства $name не существует", PHP_EOL;
    }

    public function getHistory(): array { return $this->history; }
}
