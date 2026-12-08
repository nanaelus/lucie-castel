<?php

declare(strict_types=1);

namespace Applicaiton\Controllers\Illustration;

use Application\Lib\Database\DatabaseConnection;
use Application\Model\Illustration\IllustrationRepository;
use Application\Controllers\AllIllustrations\AllIllustration;

class Illustration
{
    public function execute(string $slug): void
    {
        $illustrationRepository = new IllustrationRepository();
        $illustrationRepository->connection = new DatabaseConnection();

        $illustration = $illustrationRepository->getIllustrationBySlug($slug);

        if($illustration) {
            require('templates/front/illustration.php');
        } else {
            (new AllIllustration())->execute();
        }
    }
}