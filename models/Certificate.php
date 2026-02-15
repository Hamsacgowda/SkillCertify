<?php

class Certificate {

    public static function create($userId, $quizId, $path) {
        $stmt = Database::connect()->prepare("
            INSERT INTO user_certificates (user_id, quiz_id, certificate_path, issued_at)
            VALUES (?,?,?,NOW())
        ");
        return $stmt->execute([$userId, $quizId, $path]);
    }

    public static function byUser($userId) {
        $stmt = Database::connect()->prepare("
            SELECT c.*, q.title
            FROM user_certificates c
            JOIN quizzes q ON c.quiz_id = q.id
            WHERE c.user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getAll() {
        return Database::connect()->query("
            SELECT c.*, u.name, q.title 
            FROM user_certificates c
            JOIN users u ON u.id = c.user_id
            JOIN quizzes q ON q.id = c.quiz_id
            ORDER BY c.issued_at DESC
        ")->fetchAll();
    }

    public static function countAll() {
        return Database::connect()->query("SELECT COUNT(*) FROM user_certificates")->fetchColumn();
    }
}
