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
                (new AdminController())->dashboard();
                break;
            
            case 'admin_courses':
                (new AdminController())->courses();
                break;

            case 'admin_add_course':
                (new AdminController())->addCourse();
                break;

            case 'admin_store_course':
                (new AdminController())->storeCourse();
                break;

            case 'admin_delete_course':
                (new AdminController())->deleteCourse();
                break;

            case 'admin_quizzes':
                (new AdminController())->quizzes();
                break;

            case 'admin_add_quiz':
                (new AdminController())->addQuiz();
                break;

            case 'admin_store_quiz':
                (new AdminController())->storeQuiz();
                break;

            case 'admin_delete_quiz':
                (new AdminController())->deleteQuiz();
                break;

            case 'admin_questions':
                (new AdminController())->questions();
                break;

            case 'admin_store_question':
                (new AdminController())->storeQuestion();
                break;

            case 'admin_users':
                (new AdminController())->users();
                break;

            case 'admin_certificates':
                (new AdminController())->certificates();
                break;

            case 'admin_payments':
                (new AdminController())->payments();
                break;

            case 'admin_verify_payment':
                (new AdminController())->verifyPayment();
                break;

            case 'admin_results':
                (new AdminController())->results();
                break;

            case 'courses':
                (new UserController())->courses();
                break;

            case 'quizzes':
                (new UserController())->quizzes();
                break;

            case 'certificates':
                (new UserController())->certificates();
                break;

            case 'payments':
                (new UserController())->payments();
                break;

            case 'start_quiz':
                (new QuizController())->start();
                break;

            case 'submit_quiz':
                (new QuizController())->submit();
                break;

            case 'pay':
                (new PaymentController())->pay();
                break;

            case 'process_payment':
                (new PaymentController())->process();
                break;

            case 'payment_history':
                (new PaymentController())->history();
                break;

            case 'payment_processing':
                (new PaymentController())->processing();
                break;

            default:
                require_once 'controllers/HomeController.php';
                (new HomeController())->index();
                break;
        }
    }
}
