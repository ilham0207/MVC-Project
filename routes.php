<?php
require_once './controllers/GenreController.php';
require_once './controllers/AuthorController.php';

$route = $_GET['route'] ?? 'genres';

switch ($route) {
    case 'authors':
        $controller = new AuthorController();
        $controller->index();
        break;
    case 'genres':
    default:
        $controller = new GenreController();
        $controller->index();
        break;
}
?>
