<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class UserController {

    public function index(): void {
        Auth::requireRole('admin');
        $userModel = new UserModel();
        $page      = max(1, (int)($_GET['page_num'] ?? 1));
        $role      = $_GET['role'] ?? '';
        $total     = $userModel->countAll($role);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $users     = $userModel->getAllPaginated($page, $role);
        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create(): void {
        Auth::requireRole('admin');
        $specModel = new SpecializationModel();
        $specs     = $specModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request.');
                redirect(BASE_URL . '?page=users&action=create');
            }

            $userModel = new UserModel();
            $userId    = $userModel->create([
                'name'     => sanitize($_POST['name']),
                'email'    => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
                'role'     => $_POST['role'],
                'phone'    => sanitize($_POST['phone'] ?? ''),
            ]);

            if ($_POST['role'] === 'doctor') {
                $docModel = new DoctorModel();
                $days     = isset($_POST['available_days']) ? implode(',', $_POST['available_days']) : 'Sun,Mon,Tue,Wed,Thu';
                $docModel->create([
                    'user_id'          => $userId,
                    'specialization_id'=> (int)$_POST['specialization_id'],
                    'bio'              => sanitize($_POST['bio'] ?? ''),
                    'consultation_fee' => (float)$_POST['consultation_fee'],
                    'available_days'   => $days,
                ]);
            }

            setFlash('success', 'User created successfully.');
            redirect(BASE_URL . '?page=users');
        }

        require_once __DIR__ . '/../views/users/create.php';
    }

    public function edit(): void {
        Auth::requireRole('admin');
        $id        = (int)($_GET['id'] ?? 0);
        $userModel = new UserModel();
        $user      = $userModel->findById($id);
        if (!$user) {
            redirect(BASE_URL . '?page=errors&action=404');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request.');
                redirect(BASE_URL . '?page=users&action=edit&id=' . $id);
            }
            $userModel->update($id, [
                'name'   => sanitize($_POST['name']),
                'phone'  => sanitize($_POST['phone'] ?? ''),
                'avatar' => $user['avatar'],
            ]);
            setFlash('success', 'User updated.');
            redirect(BASE_URL . '?page=users');
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function toggle(): void {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=users');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect(BASE_URL . '?page=users');
        }
        $id      = (int)($_POST['id'] ?? 0);
        $current = Auth::currentUser();
        if ($id === (int)$current['id']) {
            setFlash('error', 'You cannot deactivate your own account.');
            redirect(BASE_URL . '?page=users');
        }
        $userModel = new UserModel();
        $userModel->toggleActive($id);
        setFlash('success', 'User status updated.');
        redirect(BASE_URL . '?page=users');
    }
}