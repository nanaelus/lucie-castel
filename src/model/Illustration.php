<?php

declare(strict_types=1);

namespace Application\Model\Illustration;

use Application\Lib\Database\DatabaseConnection;
use Application\Model\Media\Media;

require_once('src/lib/Database.php');
require_once('src/model/Media.php');

class Illustration
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $date,
        private ?string $description,
        private string $slug,
        private ?array $file_path = null,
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

    public function getFilePath(): ?array
    {
        return $this->file_path;
    }

    public function setFilePath(?array $file_path): void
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
            $illustration->setFilePath($media->getMediasByEntityIdAndType($illustration->getId(), 'illustration'));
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
            $illustration->setMedias($media->getMediasByEntityIdAndType($illustration->getId(), 'illustration'));
            return $illustration;
        }
        return null;
    }
}