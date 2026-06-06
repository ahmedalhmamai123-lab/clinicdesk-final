<?php
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class AppointmentController {

    public function index(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        $user      = Auth::currentUser();
        $role      = Auth::role();
        $page      = max(1, (int)($_GET['page_num'] ?? 1));
        $filters   = [
            'status'     => $_GET['status'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date'   => $_GET['end_date'] ?? '',
            'doctor_id'  => $_GET['doctor_id'] ?? '',
        ];

        $apptModel = new AppointmentModel();

        if ($role === 'patient') {
            $total       = $apptModel->countFiltered('patient', $user['id'], $filters);
            $paginator   = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $apptModel->getByPatient($user['id'], $page, $filters);
        } elseif ($role === 'doctor') {
            require_once __DIR__ . '/../models/DoctorModel.php';
            $docModel = new DoctorModel();
            $doctor   = $docModel->findByUserId($user['id']);
            $total    = $apptModel->countFiltered('doctor', $doctor['id'], $filters);
            $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $apptModel->getByDoctor($doctor['id'], $page, $filters);
            $todayAppts   = $apptModel->getTodayByDoctor($doctor['id']);
        } else {
            $total       = $apptModel->countFiltered('admin', 0, $filters);
            $paginator   = new Paginator($total, ITEMS_PER_PAGE, $page);
            $appointments = $apptModel->getAll($page, $filters);
            $docModel    = new DoctorModel();
            $allDoctors  = $docModel->getAll();
        }

        require_once __DIR__ . '/../views/appointments/index.php';
    }

    public function book(): void {
        Auth::requireRole('patient');
        $docModel = new DoctorModel();
        $doctors  = $docModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request.');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $user      = Auth::currentUser();
            $doctorId  = (int)$_POST['doctor_id'];
            $date      = $_POST['appt_date'];
            $time      = $_POST['appt_time'];
            $reason    = sanitize($_POST['reason'] ?? '');

            // Validate date not in past
            if ($date < date('Y-m-d')) {
                setFlash('error', 'Cannot book an appointment in the past.');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            // Validate day of week
            $doctor       = $docModel->findById($doctorId);
            $availDays    = explode(',', $doctor['available_days']);
            $dayOfWeek    = date('D', strtotime($date));
            if (!in_array($dayOfWeek, $availDays)) {
                setFlash('error', 'Doctor is not available on this day.');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            // Check conflict
            $apptModel = new AppointmentModel();
            if ($apptModel->hasConflict($doctorId, $date, $time)) {
                setFlash('error', 'This slot is already booked, please choose another time.');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $apptModel->book([
                'patient_id' => $user['id'],
                'doctor_id'  => $doctorId,
                'appt_date'  => $date,
                'appt_time'  => $time,
                'reason'     => $reason,
            ]);

            setFlash('success', 'Appointment booked successfully!');
            redirect(BASE_URL . '?page=appointments');
        }

        require_once __DIR__ . '/../views/appointments/book.php';
    }

    public function detail(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        $id        = (int)($_GET['id'] ?? 0);
        $apptModel = new AppointmentModel();
        $appointment = $apptModel->findById($id);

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
            require_once __DIR__ . '/../models/DoctorModel.php';
            $docModel = new DoctorModel();
            $doctor   = $docModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                redirect(BASE_URL . '?page=errors&action=403');
            }
        }

        require_once __DIR__ . '/../models/PrescriptionModel.php';
        $presModel   = new PrescriptionModel();
        $prescription = $presModel->findByAppointmentId($id);

        require_once __DIR__ . '/../views/appointments/detail.php';
    }

    public function updateStatus(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=appointments');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect(BASE_URL . '?page=appointments');
        }

        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $role   = Auth::role();
        $user   = Auth::currentUser();

        $apptModel   = new AppointmentModel();
        $appointment = $apptModel->findById($id);

        if (!$appointment) {
            redirect(BASE_URL . '?page=errors&action=404');
        }

        // Ownership check
        if ($role === 'patient') {
            if ($appointment['patient_id'] != $user['id'] || $status !== 'cancelled') {
                redirect(BASE_URL . '?page=errors&action=403');
            }
        }
        if ($role === 'doctor') {
            require_once __DIR__ . '/../models/DoctorModel.php';
            $docModel = new DoctorModel();
            $doctor   = $docModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                redirect(BASE_URL . '?page=errors&action=403');
            }
        }

        // الحفاظ على القيمة القديمة كقيمة افتراضية
        $filePath = $appointment['doctor_notes'] ?? ''; 

        if (isset($_FILES['doctor_notes']) && $_FILES['doctor_notes']['error'] === UPLOAD_ERR_OK) {
            
            // 1. التحقق من حجم الملف (الحد الأقصى 3 ميجا بايت)
            if ($_FILES['doctor_notes']['size'] > 3 * 1024 * 1024) {
                setFlash('error', 'File size exceeds the 3MB limit.');
                redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
            }

            // 2. التحقق من الـ MIME Type الحقيقي للملف
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $_FILES['doctor_notes']['tmp_name']);
            finfo_close($finfo);

            if ($mimeType !== 'application/pdf') {
                setFlash('error', 'Only PDF files are allowed.');
                redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
            }

            // 3. توليد اسم فريد وحفظ الملف في المجلد المخصص للمشروع
            $fileName = "report_" . $id . "_" . time() . ".pdf";
            
            // تعديل مسار الرفع المباشر ليتوافق مع قاعدة المجلدات في المشروع الخارجي والداخلي معاً
            $targetDir = __DIR__ . '/../public/uploads/prescriptions/';
            
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            if (move_uploaded_file($_FILES['doctor_notes']['tmp_name'], $targetDir . $fileName)) {
                // تخزين المسار النسبي الموحد للوصول إليه في العرض والتحميل بدون أخطاء تكرار المسارات
                $filePath = 'uploads/prescriptions/' . $fileName;
            } else {
                setFlash('error', 'Failed to upload the file.');
                redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
            }
        }

        // استدعاء الموديل لتحديث حالة الموعد وتخزين المسار النهائي
        $apptModel->updateStatus($id, $status, $filePath);
        setFlash('success', 'Appointment status updated with PDF attachment.');
        redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
    }

    public function downloadDoc(): void {
        Auth::requireRole('admin', 'doctor', 'patient');
        
        $id = (int)($_GET['id'] ?? 0);
        $apptModel = new AppointmentModel();
        $appointment = $apptModel->findById($id);

        if (!$appointment || empty($appointment['doctor_notes'])) {
            setFlash('error', 'File not found or no attachment for this appointment.');
            redirect(BASE_URL . '?page=appointments');
        }

        // فحص الملكية (Ownership Check) لمنع تسريب الملفات
        $user = Auth::currentUser();
        $role = Auth::role();
        
        if ($role === 'patient' && $appointment['patient_id'] != $user['id']) {
            redirect(BASE_URL . '?page=errors&action=403');
        }
        if ($role === 'doctor') {
            $docModel = new DoctorModel();
            $doctor = $docModel->findByUserId($user['id']);
            if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                redirect(BASE_URL . '?page=errors&action=403');
            }
        }

        // بناء المسار الموثوق لقراءة الملف وبثه
        $cleanPath = ltrim($appointment['doctor_notes'], '/');
        $fullPath = __DIR__ . '/../public/' . $cleanPath;

        if (file_exists($fullPath) && !is_dir($fullPath)) {
            // إرسال الهيدرز الصحيحة لمنع المتصفح من الكاش وتنزيله بشكل آمن ومباشر
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="report_' . $id . '.pdf"');
            header('Content-Length: ' . filesize($fullPath));
            header('Cache-Control: private, max-age=0, must-revalidate');
            header('Pragma: public');
            
            // قراءة وبث محتويات الملف عبر الـ PHP
            readfile($fullPath);
            exit;
        } else {
            setFlash('error', 'The file does not exist on the server directory.');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
        }
    }
}