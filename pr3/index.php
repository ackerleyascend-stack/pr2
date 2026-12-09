<?php
declare(strict_types=1);

require __DIR__ . '/Student.php';

$students = [
    new Student(101, 'Иванов', 'Иван', 1),
    new Student(102, 'Петрова', 'Мария', 2),
    new Student(103, 'Сидоров', 'Олег', 3),
    new Student(104, 'Орлова', 'Анна', 4),
];
$grades = [[4, 5, 4], [5, 5, 5], [3, 4, 3], [5, 4, 4]];
foreach ($students as $i => $s) {
    $s->grades = $grades[$i];
    if ($i !== 2) {
        $s->email = "student{$s->id}@example.com";
    }
}

foreach ($students as $s) {
    printf("%d | %s %s | %d курс | %s | %.2f\n", $s->id, $s->lastName, $s->firstName,
        $s->course, $s->email ?? 'не указана', $s->getAverage());
}
echo 'Всего студентов: ', Student::$totalStudents, PHP_EOL;

$try = function (string $title, callable $action): void {
    echo PHP_EOL, $title, PHP_EOL;
    try {
        $action();
    } catch (Throwable $e) {
        echo get_class($e), ': ', $e->getMessage(), PHP_EOL;
    }
};

$s = $students[0];
$try('1. Изменение id', function () use ($s) { $s->id = 999; });
$try('2. Строка в course', function () use ($s) { $s->course = 'два'; });
$try('3. Курс 7', fn() => new Student(105, 'Тест', 'Тест', 7));
$try('4. Изменение university', function () use ($students) {
    Student::$university = 'Новый университет';
    foreach ($students as $st) {
        echo $st::$university, PHP_EOL;
    }
});
$try('5. var_dump и get_object_vars', function () use ($s) {
    var_dump($s);
    print_r(get_object_vars($s));
});
$try('Дополнительно: __set', function () use ($s) {
    $s->nickname = 'x';
    print_r($s->getHistory());
});
