<?php

class Quiz {
    public static function getAll() {
        $stmt = Database::connect()->query("SELECT * FROM quizzes");
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::connect()->prepare("SELECT * FROM quizzes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO quizzes (title, description, fee, duration)
            VALUES (?, ?, ?, ?)
        ");
        $result = $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['fee'],
            $data['duration']
        ]);
        return $result ? $db->lastInsertId() : false;
    }

    public static function delete($id) {
        $stmt = Database::connect()->prepare("DELETE FROM quizzes WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function countAll() {
        return Database::connect()->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();
    }
}
