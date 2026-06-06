# ClinicDesk - Clinic Management Dashboard

## Requirements
- PHP 8.x
- MySQL
- WAMP/XAMPP
- AdminLTE 3.2.0

## Installation
1. Clone the repository
2. Download AdminLTE 3.2.0 from https://adminlte.io
3. Extract to `public/assets/adminlte/`
4. Import `database.sql` into MySQL
5. Copy `config/database.php` and update credentials
6. Visit `http://localhost/clinicdesk/`

## Default Admin Account
- Email: admin@clinic.local
- Password: Admin@1234

## Features
- Role-based access (Admin, Doctor, Patient)
- Appointment booking with conflict check
- Prescription management with PDF upload
- Reports with CSV export
- CSRF protection & prepared statements
