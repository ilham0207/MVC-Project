<?php
require_once './models/Genre.php';

class GenreController {
    public function index() {
        $genres = Genre::getAll();
        include './views/genreView.php';
    }
}
?>
