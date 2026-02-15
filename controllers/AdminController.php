<?php

require_once 'models/User.php';
require_once 'models/Quiz.php';
require_once 'models/Course.php';
require_once 'models/Result.php';
require_once 'models/Payment.php';
require_once 'models/Question.php';
require_once 'models/Certificate.php';
require_once 'config/database.php';
require_once 'core/Auth.php';

class AdminController {

    /* ============================================================
       DASHBOARD
    ============================================================ */

    public function dashboard() {

        Auth::requireAdmin();

        $db = Database::connect();

        // ===== BASIC COUNTS =====
        $totalUsers     = User::countAll();
        $totalQuizzes   = Quiz::countAll();
        $totalCourses   = Course::countAll();
        $totalAttempts  = Result::countAll();
        $totalRevenue   = Payment::totalRevenue();

        // ===== ANALYTICS DATA =====

        // Monthly Users
        $usersChart = $db->query("
            SELECT MONTH(created_at) as month, COUNT(*) as total
            FROM users
            GROUP BY MONTH(created_at)
            ORDER BY month ASC
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        // Monthly Revenue
        $revenueChart = $db->query("
            SELECT MONTH(payment_date) as month, SUM(amount) as total
            FROM payments
            WHERE status = 'verified'
            GROUP BY MONTH(payment_date)
            ORDER BY month ASC
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        // Monthly Quiz Attempts
        $attemptsChart = $db->query("
            SELECT MONTH(created_at) as month, COUNT(*) as total
            FROM results
            GROUP BY MONTH(created_at)
            ORDER BY month ASC
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        $usersData     = $this->formatMonthlyData($usersChart);
        $revenueData   = $this->formatMonthlyData($revenueChart);
        $attemptsData  = $this->formatMonthlyData($attemptsChart);

        include 'views/layout/header.php';
        include 'views/admin/dashboard.php';
        include 'views/layout/footer.php';
    }


    /* ============================================================
       FORMAT MONTHLY DATA
    ============================================================ */

    private function formatMonthlyData($data) {

        $months = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = isset($data[$i]) ? (int)$data[$i] : 0;
        }

        return $months;
    }


    /* ============================================================
       COURSES
    ============================================================ */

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


    /* ============================================================
       QUIZZES
    ============================================================ */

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
                'title'       => $_POST['title'],
                'duration'    => $_POST['duration'],
                'fee'         => $_POST['price'],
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


    /* ============================================================
       QUESTIONS
    ============================================================ */

    public function questions() {

        Auth::requireAdmin();

        $quizId   = $_GET['id'];
        $quiz     = Quiz::find($quizId);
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


    /* ============================================================
       USERS
    ============================================================ */

    public function users() {

        Auth::requireAdmin();

        $users = User::getAll();

        include 'views/layout/header.php';
        include 'views/admin/users.php';
        include 'views/layout/footer.php';
    }


    /* ============================================================
       CERTIFICATES
    ============================================================ */

    public function certificates() {

        Auth::requireAdmin();

        $certificates = Certificate::getAll();

        include 'views/layout/header.php';
        include 'views/admin/certificates.php';
        include 'views/layout/footer.php';
    }


    /* ============================================================
       PAYMENTS
    ============================================================ */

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


    /* ============================================================
       RESULTS
    ============================================================ */

    public function results() {

        Auth::requireAdmin();

        $results = Result::getAll();

        include 'views/layout/header.php';
        include 'views/admin/results.php';
        include 'views/layout/footer.php';
    }
}
