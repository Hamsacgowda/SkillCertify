<?php

class Helper {

    public static function sanitize($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function flash($message, $type = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    public static function displayFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            echo "<div class='alert alert-{$flash['type']} text-center'>
                    {$flash['message']}
                  </div>";
            unset($_SESSION['flash']);
        }
    }
}
