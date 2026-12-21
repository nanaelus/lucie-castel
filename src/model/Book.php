<?php

declare(strict_types=1);

namespace Application\Model\Book;

use Application\Lib\Database\DatabaseConnection;
use Application\Model\Media\Media;

require_once('src/lib/Database.php');

class Book
{
    public function __construct(
        private int $id,
        private string $name,
        private string $date,
        private string $attendees,
        private string $summary,
        private ?string $isbn,
        private string $slug,
        private ?string $file_path = null,
        private ?array $medias = null
        ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getAttendees(): string
    {
        return $this->attendees;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getFilePath(): ?string
    {
        return $this->file_path;
    }

    public function setFilePath(?string $file_path): void
    {
        $this->file_path = $file_path;
    }

    public function setMedias(?array $medias): void
    {
        $this->medias = $medias;
    }

    public function getMedias(): ?array
    {
        return $this->medias;
    }
}

class BookRepository
{
    public DatabaseConnection $connection;


    /**
     * Get all books from the database
     * 
     * Execute a SQL query to retrieve all books from the database and return them as an array of Book objects.
     * @return array|null An array of Book objects or null if no books are found
     */
    public function getBooks(): ?array
    {
        $media = new Media();
        $media->connection = new DatabaseConnection();
        $statement = $this->connection->getConnection()->query(
            "SELECT id, name, DATE_FORMAT(date, '%d-%m-%y') AS french_date, attendees, summary, isbn, slug FROM book"
        );
        $books = [];
        while ($row = $statement->fetch()) {
            $book = new Book($row['id'], $row['name'], $row['french_date'], $row['attendees'], $row['summary'], $row['isbn'], $row['slug']);
            $book->setFilePath($media->getMainMediaByEntityIdAndType($book->getId(), 'book'));
            $books[] = $book;
        }
        if (empty($books)) {
            return null;
        }
        return $books;
    }

    /**
     * Get highlighted books from the database
     * 
     * Execute a SQL query to retrieve highlighted books from the database and return them as an array of Book objects.
     * @return array|null An array of Book objects or null if no highlighted books are found
     */
    public function getHighlightedBooks(): ?array
    {
        $media = new Media();
        $media->connection = new DatabaseConnection();
        $statement = $this->connection->getConnection()->query(
            "SELECT id, name, DATE_FORMAT(date, '%d-%m-%y') AS french_date, attendees, summary, isbn, slug FROM book WHERE highlighted = 1"
        );
        $books = [];
        while ($row = $statement->fetch()) {
            $book = new Book($row['id'], $row['name'], $row['french_date'], $row['attendees'], $row['summary'], $row['isbn'], $row['slug']);
            $book->setFilePath($media->getMainMediaByEntityIdAndType($book->getId(), 'book'));
            $books[] = $book;
        }
        if (empty($books)) {
            return null;
        }
        return $books;
    }

    public function getBookBySlug(string $slug): ?Book
    {
        $media = new Media();
        $media->connection = new DatabaseConnection();
        $statement = $this->connection->getConnection()->query(
            "SELECT id, name, DATE_FORMAT(date, '%d-%m-%y') AS french_date, attendees, summary, isbn, slug FROM book WHERE slug = '$slug'"
        );
        $row = $statement->fetch();
        if ($row) {
            $book = new Book($row['id'], $row['name'], $row['french_date'], $row['attendees'], $row['summary'], $row['isbn'], $row['slug']);
            $book->setMedias($media->getMediasByEntityIdAndType($book->getId(), 'book'));
            return $book;
        }
        return null;
    }
}