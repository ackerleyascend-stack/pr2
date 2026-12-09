<?php
declare(strict_types=1);

class QueryBuilder
{
    private const OPERATORS = ['=', '!=', '>', '<', '>=', '<=', 'LIKE'];

    private array $columns = ['*'];
    private array $conditions = [];
    private ?string $order = null;
    private ?int $limit = null;

    private function __construct(private string $table) {}

    public static function table(string $name): static { return new static($name); }

    public function select(string ...$columns): static
    {
        $this->columns = $columns ?: ['*'];
        return $this;
    }

    public function where(string $column, string $operator, string|int $value): static
    {
        if (!in_array($operator, self::OPERATORS, true)) {
            throw new InvalidArgumentException("Недопустимый оператор: $operator");
        }
        $this->conditions[] = "$column $operator {$this->quote($value)}";
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): static
    {
        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException("Недопустимое направление: $direction");
        }
        $this->order = "$column $direction";
        return $this;
    }

    public function limit(int $count): static
    {
        if ($count <= 0) {
            throw new InvalidArgumentException('limit должен быть больше 0');
        }
        $this->limit = $count;
        return $this;
    }

    public function toSql(): string
    {
        $sql = 'SELECT ' . implode(', ', $this->columns) . " FROM {$this->table}";
        if ($this->conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }
        if ($this->order !== null) {
            $sql .= " ORDER BY {$this->order}";
        }
        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }
        return $sql;
    }

    public function __toString(): string { return $this->toSql(); }

    public function __call(string $name, array $args): static
    {
        if (str_starts_with($name, 'where') && strlen($name) > 5 && count($args) === 1) {
            return $this->where(lcfirst(substr($name, 5)), '=', $args[0]);
        }
        throw new BadMethodCallException("Метод $name не существует");
    }

    private function quote(string|int $value): string
    {
        return is_int($value) ? (string) $value : "'" . str_replace("'", "''", $value) . "'";
    }
}
