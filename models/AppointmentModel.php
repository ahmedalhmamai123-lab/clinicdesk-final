<?php
require_once __DIR__ . '/BaseModel.php';

class AppointmentModel extends BaseModel {

    public function book(array $data): bool {
        return $this->execute(
            'INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason)
             VALUES (?, ?, ?, ?, ?)',
            'iisss',
            [$data['patient_id'], $data['doctor_id'], $data['appt_date'],
             $data['appt_time'], $data['reason'] ?? null]
        );
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $result = $this->execute(
            'SELECT COUNT(*) as total FROM appointments
             WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?
             AND status != "cancelled"',
            'iss', [$doctorId, $date, $time]
        );
        return (int) $result->fetch_assoc()['total'] > 0;
    }

    public function findById(int $id): ?array {
        $result = $this->execute(
            'SELECT a.*, 
                    p.name as patient_name, p.email as patient_email, p.phone as patient_phone,
                    d.id as doctor_record_id,
                    du.name as doctor_name,
                    s.name as specialization_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.id = ?',
            'i', [$id]
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function getByPatient(int $patientId, int $page, array $filters = []): array {
        $perPage = ITEMS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;
        [$where, $types, $params] = $this->buildFilters('patient', $patientId, $filters);
        $result = $this->execute(
            "SELECT a.*, du.name as doctor_name, s.name as specialization_name
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE a.patient_id = ? $where
             ORDER BY a.appt_date DESC, a.appt_time DESC
             LIMIT ? OFFSET ?",
            'i' . $types . 'ii',
            array_merge([$patientId], $params, [$perPage, $offset])
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByDoctor(int $doctorId, int $page, array $filters = []): array {
        $perPage = ITEMS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;
        [$where, $types, $params] = $this->buildFilters('doctor', $doctorId, $filters);
        $result = $this->execute(
            "SELECT a.*, u.name as patient_name, u.phone as patient_phone
             FROM appointments a
             JOIN users u ON u.id = a.patient_id
             WHERE a.doctor_id = ? $where
             ORDER BY a.appt_date DESC, a.appt_time DESC
             LIMIT ? OFFSET ?",
            'i' . $types . 'ii',
            array_merge([$doctorId], $params, [$perPage, $offset])
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll(int $page, array $filters = []): array {
        $perPage = ITEMS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;
        [$where, $types, $params] = $this->buildFilters('admin', 0, $filters);
        $whereClause = $where ? 'WHERE ' . ltrim($where, 'AND ') : '';
        $result = $this->execute(
            "SELECT a.*, 
                    p.name as patient_name,
                    du.name as doctor_name,
                    s.name as specialization_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             $whereClause
             ORDER BY a.appt_date DESC, a.appt_time DESC
             LIMIT ? OFFSET ?",
            $types . 'ii',
            array_merge($params, [$perPage, $offset])
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countFiltered(string $scope, int $scopeId, array $filters = []): int {
        [$where, $types, $params] = $this->buildFilters($scope, $scopeId, $filters);
        if ($scope === 'patient') {
            $sql = "SELECT COUNT(*) as total FROM appointments a WHERE a.patient_id = ? $where";
            $result = $this->execute($sql, 'i' . $types, array_merge([$scopeId], $params));
        } elseif ($scope === 'doctor') {
            $sql = "SELECT COUNT(*) as total FROM appointments a WHERE a.doctor_id = ? $where";
            $result = $this->execute($sql, 'i' . $types, array_merge([$scopeId], $params));
        } else {
            $whereClause = $where ? 'WHERE ' . ltrim($where, 'AND ') : '';
            $sql = "SELECT COUNT(*) as total FROM appointments a $whereClause";
            $result = $this->execute($sql, $types, $params);
        }
        return (int) $result->fetch_assoc()['total'];
    }

    public function updateStatus(int $id, string $status, string $notes = ''): bool {
        return $this->execute(
            'UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?',
            'ssi', [$status, $notes, $id]
        );
    }

    public function getTodayByDoctor(int $doctorId): array {
        $result = $this->execute(
            'SELECT a.*, u.name as patient_name, u.phone as patient_phone
             FROM appointments a
             JOIN users u ON u.id = a.patient_id
             WHERE a.doctor_id = ? AND a.appt_date = CURDATE()
             ORDER BY a.appt_time',
            'i', [$doctorId]
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    private function buildFilters(string $scope, int $scopeId, array $filters): array {
        $conditions = [];
        $types      = '';
        $params     = [];

        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }
        if (!empty($filters['start_date'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types .= 's';
            $params[] = $filters['start_date'];
        }
        if (!empty($filters['end_date'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types .= 's';
            $params[] = $filters['end_date'];
        }
        if (!empty($filters['doctor_id']) && $scope === 'admin') {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }

        $where = $conditions ? 'AND ' . implode(' AND ', $conditions) : '';
        return [$where, $types, $params];
    }
}