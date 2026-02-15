<?php

require_once 'config/config.php';

/* Load Core Files */
require_once 'core/Router.php';

/* Load Models */
require_once 'models/User.php';
require_once 'models/Quiz.php';
require_once 'models/Course.php';
require_once 'models/Question.php';
require_once 'models/Result.php';
require_once 'models/Payment.php';
require_once 'models/Certificate.php';
require_once 'models/Review.php';

/* Load Controllers */
require_once 'controllers/HomeController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/AdminController.php';
require_once 'controllers/QuizController.php';
require_once 'controllers/PaymentController.php';
require_once 'controllers/CertificateController.php';

$page = $_GET['page'] ?? 'home';

Router::route($page);
