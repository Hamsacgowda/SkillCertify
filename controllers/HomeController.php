<?php

class HomeController {

    public function index() {
        include 'views/layout/header.php';
        include 'views/public/home.php';
        include 'views/layout/footer.php';
    }

    public function courses() {
        $quizzes = Quiz::getAll();

        include 'views/layout/header.php';
        include 'views/public/courses.php';
        include 'views/layout/footer.php';
    }

    public function about() {
        include 'views/layout/header.php';
        include 'views/public/about.php';
        include 'views/layout/footer.php';
    }

    public function contact() {
        include 'views/layout/header.php';
        include 'views/public/contact.php';
        include 'views/layout/footer.php';
    }
}
