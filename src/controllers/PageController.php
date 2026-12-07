<?php

declare(strict_types=1);

namespace Application\Controllers\PageController;

class PageController
{
    public function execute(string $page): void
    {
        switch ($page) {
            case 'mentions-legales':
                require_once('templates/legal-notices.php');
                break;
            case 'politique-confidentialite':
                require_once('templates/privacy-policy.php');
                break;
            default:
                throw new \Exception('Page not found');
        }
    }
}