<?php
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class DoctorController {

    public function index(): void {
        Auth::requireRole('admin');
        $docModel  = new DoctorModel();
        $page      = max(1, (int)($_GET['page_num'] ?? 1));
        $total     = $docModel->countAll();
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $doctors   = $docModel->getAllPaginated($page);
        require_once __DIR__ . '/../views/doctors/index.php';
    }

    public function edit(): void {
        Auth::requireRole('admin', 'doctor');
        
        $id       = (int)($_GET['id'] ?? 0);
        $docModel = new DoctorModel();
        $doctor   = $docModel->findById($id);

        if (!$doctor) {
            redirect(BASE_URL . '?page=errors&action=404');
        }

        $specModel = new SpecializationModel();
        $specs     = $specModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // معالجة الأيام: تحويل المصفوفة من الـ Checkbox إلى نص مفصول بفاصلة
            $days = isset($_POST['available_days']) && is_array($_POST['available_days'])
                ? implode(',', $_POST['available_days'])
                : ''; 

            // معالجة رفع الصورة الشخصية للطبيب
            $photoPath = $doctor['avatar'] ?? null;
            if (!empty($_FILES['photo']['name'])) {
                $newPhoto = $this->uploadPhoto($_FILES['photo'], $id);
                if ($newPhoto) {
                    $photoPath = $newPhoto;
                }
            }

            // تحديث بيانات جدول الأطباء
            $docModel->update($id, [
                'specialization_id' => (int)($_POST['specialization_id'] ?? $doctor['specialization_id']),
                'bio'               => sanitize($_POST['bio'] ?? ''),
                'consultation_fee'  => (float)($_POST['consultation_fee'] ?? 0),
                'available_days'    => $days,
            ]);

            // تحديث بيانات المستخدم المربوطة بالطبيب
            $userModel = new UserModel();
            $userModel->update($doctor['user_id'], [
                'name'   => sanitize($_POST['name'] ?? $doctor['name']),
                'phone'  => sanitize($_POST['phone'] ?? $doctor['phone']),
                'avatar' => $photoPath,
            ]);

            setFlash('success', 'Doctor profile updated successfully.');
            redirect(BASE_URL . '?page=doctors');
        }

        require_once __DIR__ . '/../views/doctors/edit.php';
    }

    private function uploadPhoto(array $file, int $doctorId): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        
        $targetDir = __DIR__ . '/../public/uploads/doctor_photos/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'doctor_' . $doctorId . '_' . time() . '.' . $ext;
        
        if (move_uploaded_file($file['tmp_name'], $targetDir . $filename)) {
            return 'uploads/doctor_photos/' . $filename;
        }
        return null;
    }
}