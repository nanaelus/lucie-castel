<?php

declare(strict_types=1);

namespace Application\Model\Illustration;

use Application\Lib\Database\DatabaseConnection;
use Application\Model\Media\Media;

require_once('src/Lib/Database.php');
require_once('src/model/media.php');

class Illustration
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $date,
        private ?string $description,
        private string $slug
        ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }
}

class IllustrationRepository
{
    public DatabaseConnection $connection;

    public function getIllustrations(): ?array
    {
        $media = new Media();
        $media->connection = new DatabaseConnection();
        $statement = $this->connection->getConnection()->query(
            "SELECT id, name, DATE_FORMAT(date, '%d-%m-%y') AS french_date, description, slug FROM illustration"
        );
        $illustrations = [];
        while ($row = $statement->fetch()) {
            $illustration = new Illustration(
                $row['id'],
                $row['name'],
                $row['french_date'],
                $row['description'],
                $row['slug']
            );
            $illustration->file_path = $media->getMediasByEntityIdAndType($illustration->getId(), 'illustration');
            $illustrations[] = $illustration;
        }
        if (empty($illustrations)) {
            return null;
        }
        return $illustrations;
    }

    public function getIllustrationBySlug(string $slug): ?Illustration
    {
        $media = new Media();
        $media->connection = new DatabaseConnection();
        $statement = $this->connection->getConnection()->query(
            "SELECT id, name, DATE_FORMAT(date, '%d-%m-%y') AS french_date, description, slug FROM illustration WHERE slug = '$slug'"
        );
        $row = $statement->fetch();
        if($row) {
            $illustration = new Illustration($row['id'], $row['name'], $row['french_date'], $row['description'], $row['slug']);
            $illustration->medias = $media->getMediasByEntityIdAndType($illustration->getId(), 'illustration');
            return $illustration;
        }
        return null;
    }
}