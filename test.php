<?php
require_once 'Book.php';
require_once 'BookRepository.php';

$repo = new BookRepository('book_store.json');

// add
$repo->saveBook(new Book("Dune", "Frank Herbert", "9780441172719"));

// get by title (case-insensitive)
$byTitle = $repo->getBookByTitle("dune");
echo "By title: " . ($byTitle ? $byTitle->getName() : "null") . PHP_EOL;

// get by isbn
$byIsbn = $repo->getBookByISBN("9780441172719");
echo "By ISBN: " . ($byIsbn ? $byIsbn->getName() : "null") . PHP_EOL;

// update
$repo->updateBook("9780441172719", new Book("Dune Messiah", "Frank Herbert", "9780441172719"));

// delete
$repo->deleteBookByISBN("9780441172719");

echo "Done.\n";