<?php
class DashboardController {

    public function index(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        $role = Auth::role();

        if ($role === 'admin') {
            $this->adminDashboard();
        } elseif ($role === 'doctor') {
            $this->doctorDashboard();
        } else {
            $this->patientDashboard();
        }
    }

    private function adminDashboard(): void {
        $db = Database::getInstance();

        $rolesResult = $db->query('SELECT role, COUNT(*) as total FROM users GROUP BY role');
        $roleStats   = [];
        while ($row = $rolesResult->fetch_assoc()) {
            $roleStats[$row['role']] = $row['total'];
        }

        $todayResult = $db->query('SELECT COUNT(*) as total FROM appointments WHERE appt_date = CURDATE()');
        $todayCount  = (int) $todayResult->fetch_assoc()['total'];

        $weekResult = $db->query(
            'SELECT status, COUNT(*) as total FROM appointments
             WHERE WEEK(appt_date) = WEEK(NOW()) GROUP BY status'
        );
        $weekStats = [];
        while ($row = $weekResult->fetch_assoc()) {
            $weekStats[$row['status']] = $row['total'];
        }

        $recentResult = $db->query(
            'SELECT a.*, p.name as patient_name, du.name as doctor_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             ORDER BY a.created_at DESC LIMIT 5'
        );
        $recentAppointments = $recentResult->fetch_all(MYSQLI_ASSOC);

        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    private function doctorDashboard(): void {
        require_once __DIR__ . '/../models/DoctorModel.php';
        require_once __DIR__ . '/../models/AppointmentModel.php';

        $user      = Auth::currentUser();
        $docModel  = new DoctorModel();
        $doctor    = $docModel->findByUserId($user['id']);

        if (!$doctor) {
            setFlash('error', 'Doctor profile not found.');
            redirect(BASE_URL . '?page=auth&action=login');
        }

        $apptModel = new AppointmentModel();
        $todayAppts = $apptModel->getTodayByDoctor($doctor['id']);

        $db = Database::getInstance();
        $statsResult = $db->query(
            'SELECT status, COUNT(*) as total FROM appointments
             WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(NOW())
             GROUP BY status',
            'i', [$doctor['id']]
        );
        $stats = [];
        while ($row = $statsResult->fetch_assoc()) {
            $stats[$row['status']] = $row['total'];
        }

        require_once __DIR__ . '/../views/dashboard/doctor.php';
    }

    private function patientDashboard(): void {
        require_once __DIR__ . '/../models/AppointmentModel.php';
        require_once __DIR__ . '/../models/PrescriptionModel.php';

        $user      = Auth::currentUser();
        $db        = Database::getInstance();

        $activeResult = $db->query(
            "SELECT COUNT(*) as total FROM appointments
             WHERE patient_id = ? AND status IN ('pending','confirmed')",
            'i', [$user['id']]
        );
        $activeCount = (int) $activeResult->fetch_assoc()['total'];

        $completedResult = $db->query(
            "SELECT COUNT(*) as total FROM appointments
             WHERE patient_id = ? AND status = 'completed'",
            'i', [$user['id']]
        );
        $completedCount = (int) $completedResult->fetch_assoc()['total'];

        $nextResult = $db->query(
            "SELECT a.*, du.name as doctor_name, s.name as specialization_name
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.patient_id = ? AND a.appt_date >= CURDATE()
             AND a.status IN ('pending','confirmed')
             ORDER BY a.appt_date, a.appt_time LIMIT 1",
            'i', [$user['id']]
        );
        $nextAppointment = $nextResult->fetch_assoc();

        $presModel = new PrescriptionModel();
        $prescriptions = $presModel->getByPatient($user['id']);

        require_once __DIR__ . '/../views/dashboard/patient.php';
    }
}