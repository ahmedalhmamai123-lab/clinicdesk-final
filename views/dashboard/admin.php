<?php
Auth::requireRole('admin');
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Dashboard</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <!-- Stats Row -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $roleStats['doctor'] ?? 0 ?></h3>
              <p>Doctors</p>
            </div>
            <div class="icon"><i class="fas fa-user-md"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $roleStats['patient'] ?? 0 ?></h3>
              <p>Patients</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $todayCount ?></h3>
              <p>Appointments Today</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $weekStats['pending'] ?? 0 ?></h3>
              <p>Pending This Week</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
          </div>
        </div>
      </div>

      <!-- Recent Appointments -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Recent Appointments</h3>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentAppointments as $appt): ?>
              <tr>
                <td><?= sanitize($appt['patient_name']) ?></td>
                <td><?= sanitize($appt['doctor_name']) ?></td>
                <td><?= formatDate($appt['appt_date']) ?></td>
                <td><?= formatTime($appt['appt_time']) ?></td>
                <td>
                  <?php
                  $badges = [
                    'pending'   => 'warning',
                    'confirmed' => 'info',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                  ];
                  $badge = $badges[$appt['status']] ?? 'secondary';
                  ?>
                  <span class="badge badge-<?= $badge ?>"><?= $appt['status'] ?></span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>