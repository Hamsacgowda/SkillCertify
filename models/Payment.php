<?php

class Payment {

    public static function create($txn, $userId, $quizId, $amount, $status, $courseId = null) {
        $stmt = Database::connect()->prepare("
            INSERT INTO payments 
            (transaction_id, user_id, quiz_id, course_id, amount, status, payment_date)
            VALUES (?,?,?,?,?,?,NOW())
        ");
        return $stmt->execute([$txn, $userId, $quizId, $courseId, $amount, $status]);
    }

    public static function byUser($userId) {
        $stmt = Database::connect()->prepare("
            SELECT p.*, COALESCE(q.title, c.title) as title
            FROM payments p
            LEFT JOIN quizzes q ON p.quiz_id = q.id
            LEFT JOIN courses c ON p.course_id = c.id
            WHERE p.user_id = ?
            ORDER BY p.payment_date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getAll() {
        return Database::connect()->query("
            SELECT p.*, u.name, COALESCE(q.title, c.title) as title 
            FROM payments p
            JOIN users u ON u.id = p.user_id
            LEFT JOIN quizzes q ON q.id = p.quiz_id
            LEFT JOIN courses c ON c.id = p.course_id
            ORDER BY p.payment_date DESC
        ")->fetchAll();
    }

    public static function totalRevenue() {
        return Database::connect()
            ->query("SELECT SUM(amount) FROM payments WHERE status='success'")
            ->fetchColumn();
    }

    public static function verify($id) {
        $stmt = Database::connect()->prepare("UPDATE payments SET status = 'success' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function checkPaymentStatus($userId, $quizId = null, $courseId = null) {
        if ($quizId) {
            $stmt = Database::connect()->prepare("
                SELECT status FROM payments 
                WHERE user_id = ? AND quiz_id = ? 
                ORDER BY payment_date DESC LIMIT 1
            ");
            $stmt->execute([$userId, $quizId]);
        } else {
            $stmt = Database::connect()->prepare("
                SELECT status FROM payments 
                WHERE user_id = ? AND course_id = ? 
                ORDER BY payment_date DESC LIMIT 1
            ");
            $stmt->execute([$userId, $courseId]);
        }
        return $stmt->fetchColumn();
    }
}
