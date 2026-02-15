<?php

class Review {
    public static function create($userId, $quizId, $rating, $comment) {
        $stmt = Database::connect()->prepare("
            INSERT INTO reviews (user_id, quiz_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$userId, $quizId, $rating, $comment]);
    }

    public static function getByQuiz($quizId) {
        $stmt = Database::connect()->prepare("
            SELECT r.*, u.name 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.quiz_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$quizId]);
        return $stmt->fetchAll();
    }
}
