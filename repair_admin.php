<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/config.php';

echo "<h2>SkillCertify Database Diagnostic & Repair Tool</h2>";

function tryConnect($host, $port, $user, $pass, $dbname = null) {
    try {
        $dsn = "mysql:host=$host;port=$port" . ($dbname ? ";dbname=$dbname" : "");
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 2, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        return $pdo;
    } catch (Exception $e) {
        return false;
    }
}

$ports_to_try = [3306, 3307, 3308];
$pdo = null;
$working_port = null;

echo "<ul>";
foreach ($ports_to_try as $port) {
    echo "<li>Testing port $port... ";
    $conn = tryConnect(DB_HOST, $port, DB_USER, DB_PASS);
    if ($conn) {
        echo "<b style='color:green'>SUCCESS!</b></li>";
        $pdo = $conn;
        $working_port = $port;
        break;
    } else {
        echo "<span style='color:red'>Failed (Refused)</span></li>";
    }
}
echo "</ul>";

if (!$pdo) {
    echo "<div style='background:#fee; padding:15px; border:1px solid red; border-radius:10px;'>";
    echo "<h3 style='color:red; margin-top:0;'>❌ CRITICAL: MySQL Server Not Found</h3>";
    echo "<p>We tried connecting to 127.0.0.1 on ports 3306, 3307, and 3308, but all were refused.</p>";
    echo "<h4>Please check these 2 things:</h4>";
    echo "<ol>";
    echo "<li><b>Start MySQL:</b> Open XAMPP and click the 'Start' button next to MySQL.</li>";
    echo "<li><b>Firewall/Antivirus:</b> Sometimes these block local connections.</li>";
    echo "</ol>";
    echo "</div>";
    exit;
}

try {
    // If we connected, check if we need to update config.php
    if ($working_port != DB_PORT) {
        echo "<p style='color:orange'>⚠️ Your MySQL is running on port <b>$working_port</b>, but your config says <b>" . DB_PORT . "</b>. Updating config.php...</p>";
        $configContent = file_get_contents('config/config.php');
        $newConfig = preg_replace("/define\('DB_PORT', '(\d+)'\);/", "define('DB_PORT', '$working_port');", $configContent);
        file_put_contents('config/config.php', $newConfig);
    }

    // Now proceed with DB repair
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $pdo->exec("USE " . DB_NAME);
    
    echo "<p style='color:green'>✅ Database '" . DB_NAME . "' ready.</p>";

    // Check and Fix All Essential Tables
    $tables_to_fix = [
        'quizzes' => [
            'fee' => 'DECIMAL(10, 2) NOT NULL DEFAULT 0.00',
            'duration' => 'INT NOT NULL COMMENT "Duration in minutes"'
        ],
        'courses' => [
            'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
            'title' => 'VARCHAR(255) NOT NULL',
            'description' => 'TEXT',
            'hours' => 'INT NOT NULL',
            'price' => 'DECIMAL(10, 2) NOT NULL DEFAULT 0.00',
            'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ],
        'questions' => [
            'question_text' => 'TEXT NOT NULL',
            'option_a' => 'VARCHAR(255) NOT NULL',
            'option_b' => 'VARCHAR(255) NOT NULL',
            'option_c' => 'VARCHAR(255)',
            'option_d' => 'VARCHAR(255)',
            'correct_option' => 'CHAR(1) NOT NULL'
        ],
        'payments' => [
            'course_id' => 'INT NULL',
            'payment_date' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ],
        'quiz_attempts' => ['attempted_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'],
        'user_certificates' => ['issued_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP']
    ];

    foreach ($tables_to_fix as $table => $columns) {
        $exists = $pdo->query("SHOW TABLES LIKE '$table'")->fetch();
        if ($exists) {
            foreach ($columns as $col => $definition) {
                $colExists = $pdo->query("SHOW COLUMNS FROM `$table` LIKE '$col'")->fetch();
                if (!$colExists) {
                    echo "<p style='color:orange'>Fixing table `$table`: Adding missing column `$col`...</p>";
                    $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$col` $definition");
                    echo "<p style='color:green'>✅ Column `$col` added to `$table`.</p>";
                }
            }
            // Special case: Make quiz_id nullable for course payments
            if ($table === 'payments') {
                $pdo->exec("ALTER TABLE payments MODIFY quiz_id INT NULL");
                $pdo->exec("ALTER TABLE payments MODIFY status VARCHAR(50) DEFAULT 'success'");
            }
        } else {
            echo "<p style='color:red'>⚠️ Table `$table` is completely missing! Running full schema import...</p>";
            $schema = file_get_contents('sql/schema.sql');
            $pdo->exec($schema);
            break; // Schema import handles all tables
        }
    }

    // Check if users table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if (!$tableCheck) {
        echo "<p style='color:orange'>Table 'users' missing. Importing schema...</p>";
        $schema = file_get_contents('sql/schema.sql');
        $pdo->exec($schema);
    }

    // Set Admin Credentials
    $adminEmail = 'admin@skill.com';
    $password = '123456';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $admin = $stmt->fetch();

    if (!$admin) {
        $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES ('Admin User', ?, ?, 'admin')");
        $insert->execute([$adminEmail, $hash]);
        echo "<p style='color:green'>✅ Admin user created.</p>";
    } else {
        $update = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
        $update->execute([$hash, $adminEmail]);
        echo "<p style='color:green'>✅ Admin password/role reset.</p>";
    }

    // Insert Demo Courses
    $coursesToEnroll = [
        ['Web Development Bootcamp', 'Master HTML, CSS, JS, and PHP in 40 hours.', 40, 4500],
        ['Python for Data Science', 'Learn Python, NumPy, and Pandas for data analysis.', 30, 3500],
        ['UI/UX Professional Certificate', 'Design beautiful interfaces with Figma and Adobe XD.', 20, 2500]
    ];
    $stmt = $pdo->prepare("INSERT INTO courses (title, description, hours, price) SELECT ?, ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = ?)");
    foreach ($coursesToEnroll as $c) {
        $stmt->execute([$c[0], $c[1], $c[2], $c[3], $c[0]]);
    }
    echo "<p style='color:green'>✅ Syncing demo courses complete.</p>";

    // Insert Demo Quizzes
    $quizzesToCreate = [
        ['PHP Fundamentals', 'Test your knowledge of basic PHP syntax and functions.', 500, 30],
        ['Advanced JavaScript', 'Deep dive into closures, prototypes, and async JS.', 600, 25],
        ['CSS Mastery', 'Advanced layouts, grid, flexbox, and animations.', 400, 20]
    ];
    $stmt = $pdo->prepare("INSERT INTO quizzes (title, description, fee, duration) SELECT ?, ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM quizzes WHERE title = ?)");
    foreach ($quizzesToCreate as $q) {
        $stmt->execute([$q[0], $q[1], $q[2], $q[3], $q[0]]);
    }
    echo "<p style='color:green'>✅ Syncing demo quizzes complete.</p>";

    // Add questions to PHP Fundamentals
    $phpQuizId = $pdo->query("SELECT id FROM quizzes WHERE title = 'PHP Fundamentals'")->fetchColumn();
    if ($phpQuizId) {
        $qCount = $pdo->query("SELECT COUNT(*) FROM questions WHERE quiz_id = $phpQuizId")->fetchColumn();
        if ($qCount == 0) {
            $questions = [
                [$phpQuizId, "What does PHP stand for?", "Personal Home Page", "Hypertext Preprocessor", "Pretext Hypertext Processor", "Private Home Page", "B"],
                [$phpQuizId, "Which symbol is used for variables in PHP?", "@", "#", "$", "&", "C"],
                [$phpQuizId, "How do you start a PHP block?", "<php>", "<?php", "<?", "<?-", "B"]
            ];
            $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
            foreach ($questions as $q) {
                $stmt->execute($q);
            }
            echo "<p style='color:green'>✅ Questions added to 'PHP Fundamentals'.</p>";
        }
    }

    // List Table Stats
    echo "<h4>Database Stats:</h4><ul>";
    echo "<li>Users: " . $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() . "</li>";
    echo "<li>Courses: " . $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn() . "</li>";
    echo "<li>Quizzes: " . $pdo->query("SELECT COUNT(*) FROM quizzes")->fetchColumn() . "</li>";
    echo "<li>Questions: " . $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn() . "</li>";
    echo "</ul>";

    echo "<div style='background:#efe; padding:15px; border:1px solid green; border-radius:10px; margin-top:20px;'>";
    echo "<h3 style='margin-top:0'>🚀 Repair & Demo Data Ready!</h3>";
    echo "<p>You can now login with:</p>";
    echo "<ul><li><b>Email:</b> $adminEmail</li><li><b>Password:</b> $password</li></ul>";
    echo "<p><a href='index.php?page=admin_login' style='padding:10px 20px; background:green; color:white; text-decoration:none; border-radius:5px;'>GO TO LOGIN PAGE</a></p>";
    echo "</div>";

} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error during repair: " . $e->getMessage() . "</p>";
}
