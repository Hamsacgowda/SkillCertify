<?php

class QuizController {

    private function requireLogin() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function start() {
        Auth::requireLogin();

        $quizId = $_GET['id'];
        $userId = Auth::user()['id'];
        
        $status = Payment::checkPaymentStatus($userId, $quizId);
        if ($status !== 'success') {
            header("Location: index.php?page=quizzes&error=payment_required");
            exit;
        }

        $quiz = Quiz::find($quizId);
        $questions = Question::getByQuiz($quizId);

        include 'views/layout/header.php';
        include 'views/user/quiz.php';
        include 'views/layout/footer.php';
    }

    public function submit() {
        Auth::requireLogin();

        $quizId = $_POST['quiz_id'];
        $quiz = Quiz::find($quizId);
        $questions = Question::getByQuiz($quizId);
        $userId = Auth::user()['id'];

        $score = 0;
        foreach ($questions as $q) {
            $userAnswer = $_POST['q' . $q['id']] ?? null;
            if ($userAnswer === $q['correct_option']) {
                $score++;
            }
        }

        $totalQuestions = count($questions);
        $percentage = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;
        $passed = $percentage >= 40;

        Result::create($userId, $quizId, $percentage, $passed);

        include 'views/layout/header.php';
        include 'views/user/result.php';
        include 'views/layout/footer.php';
    }
}
