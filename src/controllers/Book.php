<?php

declare(strict_types=1);

namespace Application\Controllers\Book;

require_once('src/controllers/AllBooks.php');

use Application\lib\Database\DatabaseConnection;
use Application\Model\Book\BookRepository;
use Application\Controllers\AllBooks\AllBooks;

class Book
{
    public function execute(string $slug): void
    {
        $BookRepository = new BookRepository();
        $BookRepository->connection = new DatabaseConnection();

        $book = $BookRepository->getBookBySlug($slug);
        
        if($book) {
            require('templates/front/book.php');
        } else {
            (new AllBooks())->execute();     
        }
    }
}