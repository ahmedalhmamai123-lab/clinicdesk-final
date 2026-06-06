<?php
Auth::requireRole('patient');
$pageTitle = 'My Dashboard';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Welcome, <?= sanitize(Auth::currentUser()['name']) ?></h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <!-- Stats -->
      <div class="row">
        <div class="col-lg-4 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $activeCount ?></h3>
              <p>Active Appointments</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <a href="<?= BASE_URL ?>?page=appointments" class="small-box-footer">View All</a>
          </div>
        </div>
        <div class="col-lg-4 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $completedCount ?></h3>
              <p>Completed Appointments</p>
            </div>
            <div class="icon"><i class="fas fa-check-double"></i></div>
          </div>
        </div>
        <div class="col-lg-4 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= count($prescriptions) ?></h3>
              <p>Prescriptions</p>
            </div>
            <div class="icon"><i class="fas fa-file-medical"></i></div>
            <a href="<?= BASE_URL ?>?page=prescriptions" class="small-box-footer">View All</a>
          </div>
        </div>
      </div>

      <!-- Next Appointment -->
      <?php if ($nextAppointment): ?>
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Next Appointment</h3>
        </div>
        <div class="card-body">
          <p><strong>Doctor:</strong> Dr. <?= sanitize($nextAppointment['doctor_name']) ?></p>
          <p><strong>Specialization:</strong> <?= sanitize($nextAppointment['specialization_name']) ?></p>
          <p><strong>Date:</strong> <?= formatDate($nextAppointment['appt_date']) ?></p>
          <p><strong>Time:</strong> <?= formatTime($nextAppointment['appt_time']) ?></p>
          <span class="badge badge-info"><?= $nextAppointment['status'] ?></span>
        </div>
      </div>
      <?php else: ?>
      <div class="alert alert-info">
        No upcoming appointments.
        <a href="<?= BASE_URL ?>?page=appointments&action=book">Book one now!</a>
      </div>
      <?php endif; ?>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>