<?php

class Question {
    public static function getByQuiz($quizId) {
        $stmt = Database::connect()->prepare("SELECT * FROM questions WHERE quiz_id = ?");
        $stmt->execute([$quizId]);
        return $stmt->fetchAll();
    }

    public static function create($quizId, $text, $a, $b, $c, $d, $correct) {
        $stmt = Database::connect()->prepare("
            INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$quizId, $text, $a, $b, $c, $d, $correct]);
    }

    public static function delete($id) {
        $stmt = Database::connect()->prepare("DELETE FROM questions WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function countByQuiz($quizId) {
        $stmt = Database::connect()->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
        $stmt->execute([$quizId]);
        return $stmt->fetchColumn();
    }
}
