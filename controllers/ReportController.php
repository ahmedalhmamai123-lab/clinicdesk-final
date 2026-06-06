<?php
require_once __DIR__ . '/../models/DoctorModel.php';

class ReportController {

    public function index(): void {
        Auth::requireRole('admin');
        $docModel   = new DoctorModel();
        $allDoctors = $docModel->getAll();
        $results    = [];
        $summary    = [];

        $startDate = $_GET['start_date'] ?? '';
        $endDate   = $_GET['end_date']   ?? '';
        $doctorId  = (int)($_GET['doctor_id'] ?? 0);
        $status    = $_GET['status'] ?? '';

        if ($startDate && $endDate) {
            if ($startDate > $endDate) {
                setFlash('error', 'Start date must be before end date.');
                redirect(BASE_URL . '?page=reports');
            }

            $conditions = ['a.appt_date >= ?', 'a.appt_date <= ?'];
            $types      = 'ss';
            $params     = [$startDate, $endDate];

            if ($doctorId) {
                $conditions[] = 'a.doctor_id = ?';
                $types .= 'i';
                $params[] = $doctorId;
            }
            if ($status) {
                $conditions[] = 'a.status = ?';
                $types .= 's';
                $params[] = $status;
            }

            $where  = 'WHERE ' . implode(' AND ', $conditions);
            $db     = Database::getInstance();
            $result = $db->query(
                "SELECT a.*, p.name as patient_name, du.name as doctor_name,
                        s.name as specialization_name
                 FROM appointments a
                 JOIN users p ON p.id = a.patient_id
                 JOIN doctors d ON d.id = a.doctor_id
                 JOIN users du ON du.id = d.user_id
                 JOIN specializations s ON s.id = d.specialization_id
                 $where ORDER BY a.appt_date, a.appt_time",
                $types, $params
            );
            $results = $result->fetch_all(MYSQLI_ASSOC);

            foreach ($results as $r) {
                $summary[$r['status']] = ($summary[$r['status']] ?? 0) + 1;
            }

            // CSV Export
            if (($_GET['export'] ?? '') === 'csv') {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="report.csv"');
                $out = fopen('php://output', 'w');
                fputcsv($out, ['Patient', 'Doctor', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);
                foreach ($results as $row) {
                    fputcsv($out, [
                        $row['patient_name'], $row['doctor_name'],
                        $row['specialization_name'], $row['appt_date'],
                        $row['appt_time'], $row['status'], $row['reason']
                    ]);
                }
                fclose($out);
                exit;
            }
        }

        require_once __DIR__ . '/../views/reports/index.php';
    }
}