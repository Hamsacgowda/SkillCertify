<?php

class Course {
    public static function getAll() {
        $stmt = Database::connect()->query("SELECT * FROM courses ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::connect()->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $stmt = Database::connect()->prepare("
            INSERT INTO courses (title, description, hours, price)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['hours'],
            $data['price']
        ]);
    }

    public static function delete($id) {
        $stmt = Database::connect()->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function countAll() {
        return Database::connect()->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    }
}
