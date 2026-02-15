<?php

class Result {
    public static function create($userId, $quizId, $score, $passed) {
        $stmt = Database::connect()->prepare("
            INSERT INTO quiz_attempts (user_id, quiz_id, score, passed)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$userId, $quizId, $score, $passed]);
    }

    public static function byUser($userId) {
        $stmt = Database::connect()->prepare("
            SELECT r.*, q.title 
            FROM quiz_attempts r 
            JOIN quizzes q ON r.quiz_id = q.id 
            WHERE r.user_id = ? 
            ORDER BY r.attempted_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getAll() {
        return Database::connect()->query("
            SELECT r.*, u.name, q.title 
            FROM quiz_attempts r 
            JOIN users u ON u.id = r.user_id
            JOIN quizzes q ON q.id = r.quiz_id 
            ORDER BY r.attempted_at DESC
        ")->fetchAll();
    }

    public static function countAll() {
        return Database::connect()->query("SELECT COUNT(*) FROM quiz_attempts")->fetchColumn();
    }
}
