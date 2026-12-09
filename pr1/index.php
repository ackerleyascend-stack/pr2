<?php
declare(strict_types=1);

spl_autoload_register(fn(string $c) => require __DIR__ . "/$c.php");

$library = new Library();
$b1 = new Book('Мастер и Маргарита', 'М. Булгаков', 1967, 480);
foreach ([
    $b1,
    new Book('Собачье сердце', 'М. Булгаков', 1987, 160),
    new Book('Война и мир', 'Л. Толстой', 1869, 1300),
    new Book('Преступление и наказание', 'Ф. Достоевский', 1866, 670),
    new Book('Мы', 'Е. Замятин', 1924, 220),
] as $book) {
    $library->addBook($book);
}

$library->printAll();
echo 'Книги Булгакова:', PHP_EOL;
foreach ($library->findByAuthor('М. Булгаков') as $book) {
    echo $book->getInfo(), PHP_EOL;
}
echo 'Всего книг: ', $library->count(), PHP_EOL;
echo 'Самая старая: ', $library->getOldest()?->getInfo(), PHP_EOL;

$b2 = $b1;
$b3 = clone $b1;
$b1->title = 'Новое название';
echo '$b1: ', $b1->getInfo(), PHP_EOL;
echo '$b2: ', $b2->getInfo(), PHP_EOL;
echo '$b3: ', $b3->getInfo(), PHP_EOL;
