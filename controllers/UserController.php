<?php

class UserController {

    public function dashboard() {
        Auth::requireLogin();

        $userId = Auth::user()['id'];
        $attempts = Result::byUser($userId);

        include 'views/layout/header.php';
        include 'views/user/dashboard.php';
        include 'views/layout/footer.php';
    }

    public function certificates() {
        Auth::requireLogin();

        $userId = Auth::user()['id'];
        $certificates = Certificate::byUser($userId);

        include 'views/layout/header.php';
        include 'views/user/certificates.php';
        include 'views/layout/footer.php';
    }

    public function payments() {
        Auth::requireLogin();

        $userId = Auth::user()['id'];
        $payments = Payment::byUser($userId);

        include 'views/layout/header.php';
        include 'views/user/payments.php';
        include 'views/layout/footer.php';
    }

    public function courses() {
        Auth::requireLogin();
        $userId = Auth::user()['id'];
        $courses = Course::getAll();

        foreach ($courses as &$course) {
            $course['payment_status'] = Payment::checkPaymentStatus($userId, null, $course['id']);
        }

        include 'views/layout/header.php';
        include 'views/user/courses.php';
        include 'views/layout/footer.php';
    }

    public function quizzes() {
        Auth::requireLogin();
        $userId = Auth::user()['id'];
        $quizzes = Quiz::getAll();

        foreach ($quizzes as &$quiz) {
            $quiz['payment_status'] = Payment::checkPaymentStatus($userId, $quiz['id']);
        }

        include 'views/layout/header.php';
        include 'views/user/quizzes.php';
        include 'views/layout/footer.php';
    }
}
