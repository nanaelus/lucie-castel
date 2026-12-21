<?php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . $folder);

require_once('src/controllers/Homepage.php');
require_once('src/controllers/AllBooks.php');
require_once('src/controllers/AllIllustrations.php');
require_once('src/controllers/AllWorkshops.php');
require_once('src/controllers/Contact.php');
require_once('src/controllers/Book.php');
require_once('src/controllers/Illustration.php');
require_once('src/controllers/SendMail.php');
require_once('src/controllers/PageController.php');
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Application\Controllers\Homepage\Homepage;
use Application\Controllers\AllBooks\AllBooks;
use Application\Controllers\AllIllustrations\AllIllustrations;
use Application\Controllers\AllWorkshops\AllWorkshops;
use Application\Controllers\Contact\Contact;
use Application\Controllers\Book\Book;
use Applicaiton\Controllers\Illustration\Illustration;
use Application\Controllers\SendMail\SendMail;
use Application\Controllers\PageController\PageController;

try {
    if (isset($_GET['action']) && $_GET['action'] !== '') {
        if ($_GET['action'] === 'mes-livres') {
            if(isset($_GET['slug']) && $_GET['slug'] !== '') {
                (new Book())->execute($_GET['slug']);
            } else {
                (new AllBooks())->execute();
            }
        } elseif ($_GET['action'] === 'mes-illustrations') {
            if(isset($_GET['slug']) && $_GET['slug'] !== '') {
                (new Illustration())->execute($_GET['slug']);
            } else {
                (new AllIllustrations())->execute();
            }
        } elseif ($_GET['action'] === 'mes-ateliers') {
            (new AllWorkshops())->execute();
        } elseif ($_GET['action'] === 'contact') {
            (new Contact())->execute();
        } elseif ($_GET['action'] === 'mail') {
            (new SendMail())->execute($_POST);
        } elseif ($_GET['action'] === 'mentions-legales') {
            (new PageController())->execute('mentions-legales');
        } elseif ($_GET['action'] === 'politique-confidentialite') {
            (new PageController())->execute('politique-confidentialite');
        }
    } else {
        (new Homepage())->execute();
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}