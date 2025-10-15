<?php
require_once './models/Author.php';

class AuthorController {
    public function index() {
        $authors = Author::getAll();
        include './views/authorView.php';
    }
}
?>
