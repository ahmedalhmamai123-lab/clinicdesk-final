<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';

$page   = $_GET['page']   ?? 'auth';
$action = $_GET['action'] ?? null; // عدلنا القيمة الافتراضية هنا لتكون null

switch ($page) {
    case 'auth':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'logout') $controller->logout();
        else $controller->login();
        break;

    case 'dashboard':
        require_once __DIR__ . '/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'users':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        match($action) {
            'create' => $controller->create(),
            'edit'   => $controller->edit(),
            'toggle' => $controller->toggle(),
            default  => $controller->index(),
        };
        break;

    case 'doctors':
        require_once __DIR__ . '/controllers/DoctorController.php';
        $controller = new DoctorController();
        // هنا قمنا بالتأكد أن أي طلب لـ doctors بدون action يذهب للـ index ولا يذهب للـ login
        match($action) {
            'create' => $controller->create(),
            'edit'   => $controller->edit(),
            default  => $controller->index(), 
        };
        break;

    case 'appointments':
        require_once __DIR__ . '/controllers/AppointmentController.php';
        $controller = new AppointmentController();
        match($action) {
            'book'         => $controller->book(),
            'detail'       => $controller->detail(),
            'updateStatus' => $controller->updateStatus(),
            'downloadDoc'  => $controller->downloadDoc(),
            default        => $controller->index(),
        };
        break;

    case 'prescriptions':
        require_once __DIR__ . '/controllers/PrescriptionController.php';
        $controller = new PrescriptionController();
        match($action) {
            'add'      => $controller->add(),
            'download' => $controller->download(),
            default    => $controller->index(),
        };
        break;

    case 'reports':
        require_once __DIR__ . '/controllers/ReportController.php';
        $controller = new ReportController();
        $controller->index();
        break;

    case 'specializations':
        require_once __DIR__ . '/controllers/SpecializationController.php';
        $controller = new SpecializationController();
        match($action) {
            'create' => $controller->create(),
            'delete' => $controller->delete(),
            default  => $controller->index(),
        };
        break;

    case 'errors':
        if ($action === '403') require_once __DIR__ . '/views/errors/403.php';
        else require_once __DIR__ . '/views/errors/404.php';
        break;

    default:
        require_once __DIR__ . '/views/errors/404.php';
}