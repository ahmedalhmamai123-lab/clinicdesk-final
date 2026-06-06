<?php
require_once __DIR__ . '/../models/SpecializationModel.php';

class SpecializationController {

    public function index(): void {
        Auth::requireRole('admin');
        $specModel = new SpecializationModel();
        $specs     = $specModel->getAll();
        require_once __DIR__ . '/../views/specializations/index.php';
    }

    public function create(): void {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request.');
                redirect(BASE_URL . '?page=specializations');
            }
            $specModel = new SpecializationModel();
            $specModel->create(sanitize($_POST['name']));
            setFlash('success', 'Specialization added.');
            redirect(BASE_URL . '?page=specializations');
        }
        redirect(BASE_URL . '?page=specializations');
    }

    public function delete(): void {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=specializations');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect(BASE_URL . '?page=specializations');
        }
        $id        = (int)($_POST['id'] ?? 0);
        $specModel = new SpecializationModel();
        if (!$specModel->isSafeToDelete($id)) {
            setFlash('error', 'Cannot delete: doctors are using this specialization.');
            redirect(BASE_URL . '?page=specializations');
        }
        $specModel->delete($id);
        setFlash('success', 'Specialization deleted.');
        redirect(BASE_URL . '?page=specializations');
    }
}