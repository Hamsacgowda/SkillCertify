<?php

class AdminController {

    public function dashboard() {
        Auth::requireAdmin();

        $totalUsers = User::countAll();
        $totalQuizzes = Quiz::countAll();
        $totalCourses = Course::countAll();
        $totalAttempts = Result::countAll();
        $totalRevenue = Payment::totalRevenue();

        include 'views/layout/header.php';
        include 'views/admin/dashboard.php';
        include 'views/layout/footer.php';
    }

    public function courses() {
        Auth::requireAdmin();

        $courses = Course::getAll();

        include 'views/layout/header.php';
        include 'views/admin/courses.php';
        include 'views/layout/footer.php';
    }

    public function addCourse() {
        Auth::requireAdmin();

        include 'views/layout/header.php';
        include 'views/admin/add_course.php';
        include 'views/layout/footer.php';
    }

    public function storeCourse() {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Course::create([
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'hours' => $_POST['hours'],
                'price' => $_POST['price']
            ]);
        }

        header("Location: index.php?page=admin_courses");
        exit;
    }

    public function deleteCourse() {
        Auth::requireAdmin();

        Course::delete($_GET['id']);

        header("Location: index.php?page=admin_courses");
        exit;
    }

    public function quizzes() {
        Auth::requireAdmin();

        $quizzes = Quiz::getAll();

        include 'views/layout/header.php';
        include 'views/admin/quizzes.php';
        include 'views/layout/footer.php';
    }

    public function addQuiz() {
        Auth::requireAdmin();

        include 'views/layout/header.php';
        include 'views/admin/add_quiz.php';
        include 'views/layout/footer.php';
    }

    public function storeQuiz() {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $quizId = Quiz::create([
                'title' => $_POST['title'],
                'duration' => $_POST['duration'],
                'fee' => $_POST['price'],
                'description' => $_POST['description'] ?? ''
            ]);

            if ($quizId) {
                header("Location: index.php?page=admin_questions&id=" . $quizId);
                exit;
            }
        }

        header("Location: index.php?page=admin_quizzes");
        exit;
    }

    public function deleteQuiz() {
        Auth::requireAdmin();

        Quiz::delete($_GET['id']);

        header("Location: index.php?page=admin_quizzes");
        exit;
    }

    public function questions() {
        Auth::requireAdmin();

        $quizId = $_GET['id'];
        $quiz = Quiz::find($quizId);
        $questions = Question::getByQuiz($quizId);

        include 'views/layout/header.php';
        include 'views/admin/questions.php';
        include 'views/layout/footer.php';
    }

    public function storeQuestion() {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Question::create(
                $_GET['id'],
                $_POST['question'],
                $_POST['option_a'],
                $_POST['option_b'],
                $_POST['option_c'] ?? '',
                $_POST['option_d'] ?? '',
                $_POST['correct_option']
            );
        }

        header("Location: index.php?page=admin_questions&id=" . $_GET['id']);
        exit;
    }

    public function users() {
        Auth::requireAdmin();
        $users = User::getAll();
        
        include 'views/layout/header.php';
        include 'views/admin/users.php';
        include 'views/layout/footer.php';
    }

    public function certificates() {
        Auth::requireAdmin();
        $certificates = Certificate::getAll();
        
        include 'views/layout/header.php';
        include 'views/admin/certificates.php';
        include 'views/layout/footer.php';
    }

    public function payments() {
        Auth::requireAdmin();
        $payments = Payment::getAll();
        
        include 'views/layout/header.php';
        include 'views/admin/payments.php';
        include 'views/layout/footer.php';
    }

    public function verifyPayment() {
        Auth::requireAdmin();
        
        if (isset($_GET['id'])) {
            Payment::verify($_GET['id']);
        }

        header("Location: index.php?page=admin_payments");
        exit;
    }

    public function results() {
        Auth::requireAdmin();
        $results = Result::getAll();
        
        include 'views/layout/header.php';
        include 'views/admin/results.php';
        include 'views/layout/footer.php';
    }
}
