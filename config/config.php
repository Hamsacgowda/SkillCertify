<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


define('SITE_NAME', 'SkillCertify');
define('BASE_URL', 'http://localhost/SkillCertify/');

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');   // Changed from 3307 to 3306
define('DB_NAME', 'skillcertify');
define('DB_USER', 'root');
define('DB_PASS', '');

/*
 |-------------------------------------------------
 | Load core files ONCE
 |-------------------------------------------------
*/
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../core/Auth.php';
