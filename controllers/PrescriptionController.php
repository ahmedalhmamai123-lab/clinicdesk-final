<?php
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class PrescriptionController {

    public function index(): void {
        Auth::requireRole('patient');
        $user      = Auth::currentUser();
        $presModel = new PrescriptionModel();
        $prescriptions = $presModel->getByPatient($user['id']);
        require_once __DIR__ . '/../views/prescriptions/index.php';
    }

    public function add(): void {
        Auth::requireRole('doctor');
        $apptId    = (int)($_GET['appt_id'] ?? 0);
        $apptModel = new AppointmentModel();
        $appointment = $apptModel->findById($apptId);

        if (!$appointment) {
            redirect(BASE_URL . '?page=errors&action=404');
        }

        // Ownership check
        $user     = Auth::currentUser();
        $docModel = new DoctorModel();
        $doctor   = $docModel->findByUserId($user['id']);
        if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
            redirect(BASE_URL . '?page=errors&action=403');
        }
        if ($appointment['status'] !== 'completed') {
            setFlash('error', 'Can only add prescription for completed appointments.');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $apptId);
        }

        $presModel = new PrescriptionModel();
        if ($presModel->findByAppointmentId($apptId)) {
            setFlash('error', 'Prescription already exists for this appointment.');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $apptId);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request.');
                redirect(BASE_URL . '?page=prescriptions&action=add&appt_id=' . $apptId);
            }

            $filePath = null;
            if (!empty($_FILES['prescription_file']['name'])) {
                $filePath = $this->uploadPDF($_FILES['prescription_file'], $apptId);
                if (!$filePath) {
                    setFlash('error', 'Invalid file. PDF only, max 3MB.');
                    redirect(BASE_URL . '?page=prescriptions&action=add&appt_id=' . $apptId);
                }
            }

            $presModel->create([
                'appointment_id' => $apptId,
                'diagnosis'      => sanitize($_POST['diagnosis']),
                'medications'    => sanitize($_POST['medications']),
                'notes'          => sanitize($_POST['notes'] ?? ''),
                'file_path'      => $filePath,
            ]);

            setFlash('success', 'Prescription added successfully.');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $apptId);
        }

        require_once __DIR__ . '/../views/prescriptions/add.php';
    }

    public function download(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        $apptId    = (int)($_GET['id'] ?? 0);
        $apptModel = new AppointmentModel();
        $appointment = $apptModel->findById($apptId);

        if (!$appointment) {
            redirect(BASE_URL . '?page=errors&action=404');
        }

        // Ownership check
        $user = Auth::currentUser();
        $role = Auth::role();
        if ($role === 'patient' && $appointment['patient_id'] != $user['id']) {
            redirect(BASE_URL . '?page=errors&action=403');
        }
        if ($role === 'doctor') {
            $docModel = new DoctorModel();
            $doctor   = $docModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                redirect(BASE_URL . '?page=errors&action=403');
            }
        }

        $presModel    = new PrescriptionModel();
        $prescription = $presModel->findByAppointmentId($apptId);

        if (!$prescription || !$prescription['file_path']) {
            setFlash('error', 'No file available for this prescription.');
            redirect(BASE_URL . '?page=prescriptions');
        }

        $filePath = __DIR__ . '/../public/uploads/' . $prescription['file_path'];
        if (!file_exists($filePath)) {
            setFlash('error', 'File not found on server.');
            redirect(BASE_URL . '?page=prescriptions');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        readfile($filePath);
        exit;
    }

    private function uploadPDF(array $file, int $apptId): ?string {
        if ($file['size'] > 3145728) return null;
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if ($mime !== 'application/pdf') return null;
        $filename = 'prescription_' . $apptId . '_' . time() . '.pdf';
        $dest     = __DIR__ . '/../public/uploads/prescriptions/' . $filename;
        move_uploaded_file($file['tmp_name'], $dest);
        return 'prescriptions/' . $filename;
    }
}