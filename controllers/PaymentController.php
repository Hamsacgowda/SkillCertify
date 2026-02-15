<?php

require_once 'models/Payment.php';
require_once 'models/Quiz.php';

class PaymentController {

    public function pay() {
        Auth::requireLogin();
        $quizId = $_GET['id'] ?? null;
        $courseId = $_GET['course_id'] ?? null;

        if (!$quizId && !$courseId) {
            header("Location: index.php?page=courses");
            exit;
        }
        
        $item = null;
        $type = '';
        if ($quizId) {
            $item = Quiz::find($quizId);
            $type = 'quiz';
        } else {
            $item = Course::find($courseId);
            $type = 'course';
        }

        if (!$item) {
            header("Location: index.php?page=courses");
            exit;
        }

        $userId = Auth::user()['id'];
        $status = Payment::checkPaymentStatus($userId, $quizId, $courseId);
        if ($status === 'success' || $status === 'pending') {
            header("Location: index.php?page=" . ($type === 'quiz' ? 'quizzes' : 'courses'));
            exit;
        }

        include 'views/layout/header.php';
        include 'views/user/payment.php';
        include 'views/layout/footer.php';
    }

    public function process() {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=courses");
            exit;
        }

        $quizId = $_POST['quiz_id'] ?? null;
        $courseId = $_POST['course_id'] ?? null;
        $item = null;
        $type = '';

        if ($quizId) {
            $item = Quiz::find($quizId);
            $type = 'quiz';
        } else {
            $item = Course::find($courseId);
            $type = 'course';
        }

        if (!$item) {
            header("Location: index.php?page=courses");
            exit;
        }

        $userId = Auth::user()['id'];
        $transactionId = $_POST['transaction_id'] ?? null;
        
        if (empty($transactionId)) {
            header("Location: index.php?page=pay&" . ($type === 'quiz' ? 'id=' . $quizId : 'course_id=' . $courseId) . "&error=missing_id");
            exit;
        }

        $fee = $type === 'quiz' ? $item['fee'] : $item['price'];
        
        Payment::create($transactionId, $userId, $quizId, $fee, 'pending', $courseId);

        header("Location: index.php?page=payment_processing&type=" . $type);
        exit;
    }

    public function processing() {
        Auth::requireLogin();
        $type = $_GET['type'] ?? 'quiz';
        
        include 'views/layout/header.php';
        include 'views/user/payment_processing.php';
        include 'views/layout/footer.php';
    }

    public function history() {
        Auth::requireLogin();
        $payments = Payment::byUser(Auth::user()['id']);
        include 'views/layout/header.php';
        include 'views/user/payments.php';
        include 'views/layout/footer.php';
    }
}
