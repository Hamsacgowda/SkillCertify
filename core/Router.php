<?php

class Router
{
    public static function route($page)
    {
        switch ($page) {

            case 'home':
                require_once 'controllers/HomeController.php';
                (new HomeController())->index();
                break;

            case 'login':
                require_once 'controllers/AuthController.php';
                (new AuthController())->login();
                break;

            case 'admin_login':
                require_once 'controllers/AuthController.php';
                (new AuthController())->adminLogin();
                break;

            case 'register':
                require_once 'controllers/AuthController.php';
                (new AuthController())->register();
                break;

            case 'logout':
                require_once 'controllers/AuthController.php';
                (new AuthController())->logout();
                break;

            case 'dashboard':
                require_once 'controllers/UserController.php';
                (new UserController())->dashboard();
                break;

            case 'admin_dashboard':
                require_once 'controllers/AdminController.php';
                (new AdminController())->dashboard();
                break;

            case 'admin_courses':
                require_once 'controllers/AdminController.php';
                (new AdminController())->courses();
                break;

            case 'admin_add_course':
                require_once 'controllers/AdminController.php';
                (new AdminController())->addCourse();
                break;

            case 'admin_store_course':
                require_once 'controllers/AdminController.php';
                (new AdminController())->storeCourse();
                break;

            case 'admin_delete_course':
                require_once 'controllers/AdminController.php';
                (new AdminController())->deleteCourse();
                break;

            case 'admin_quizzes':
                require_once 'controllers/AdminController.php';
                (new AdminController())->quizzes();
                break;

            case 'admin_add_quiz':
                require_once 'controllers/AdminController.php';
                (new AdminController())->addQuiz();
                break;

            case 'admin_store_quiz':
                require_once 'controllers/AdminController.php';
                (new AdminController())->storeQuiz();
                break;

            case 'admin_delete_quiz':
                require_once 'controllers/AdminController.php';
                (new AdminController())->deleteQuiz();
                break;

            case 'admin_questions':
                require_once 'controllers/AdminController.php';
                (new AdminController())->questions();
                break;

            case 'admin_store_question':
                require_once 'controllers/AdminController.php';
                (new AdminController())->storeQuestion();
                break;

            case 'admin_users':
                require_once 'controllers/AdminController.php';
                (new AdminController())->users();
                break;

            case 'admin_certificates':
                require_once 'controllers/AdminController.php';
                (new AdminController())->certificates();
                break;

            case 'admin_payments':
                require_once 'controllers/AdminController.php';
                (new AdminController())->payments();
                break;

            case 'admin_verify_payment':
                require_once 'controllers/AdminController.php';
                (new AdminController())->verifyPayment();
                break;

            case 'admin_results':
                require_once 'controllers/AdminController.php';
                (new AdminController())->results();
                break;

            case 'courses':
                require_once 'controllers/UserController.php';
                (new UserController())->courses();
                break;

            case 'quizzes':
                require_once 'controllers/UserController.php';
                (new UserController())->quizzes();
                break;

            case 'certificates':
                require_once 'controllers/UserController.php';
                (new UserController())->certificates();
                break;

            case 'payments':
                require_once 'controllers/UserController.php';
                (new UserController())->payments();
                break;

            case 'start_quiz':
                require_once 'controllers/QuizController.php';
                (new QuizController())->start();
                break;

            case 'submit_quiz':
                require_once 'controllers/QuizController.php';
                (new QuizController())->submit();
                break;

            case 'pay':
                require_once 'controllers/PaymentController.php';
                (new PaymentController())->pay();
                break;

            case 'process_payment':
                require_once 'controllers/PaymentController.php';
                (new PaymentController())->process();
                break;

            case 'payment_history':
                require_once 'controllers/PaymentController.php';
                (new PaymentController())->history();
                break;

            case 'payment_processing':
                require_once 'controllers/PaymentController.php';
                (new PaymentController())->processing();
                break;

            default:
                require_once 'controllers/HomeController.php';
                (new HomeController())->index();
                break;
        }
    }
}
