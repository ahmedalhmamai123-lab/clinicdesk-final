<?php
Auth::requireRole('doctor');
$pageTitle = 'Doctor Dashboard';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Welcome, <?= sanitize($doctor['name']) ?></h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <!-- Stats -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= count($todayAppts) ?></h3>
              <p>Today's Appointments</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $stats['pending'] ?? 0 ?></h3>
              <p>Pending This Month</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $stats['completed'] ?? 0 ?></h3>
              <p>Completed This Month</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
          </div>
        </div>
      </div>

      <!-- Today's Schedule -->
      <div class="card">
        <div class="card-header bg-primary">
          <h3 class="card-title text-white">Today's Schedule</h3>
        </div>
        <div class="card-body p-0">
          <?php if (empty($todayAppts)): ?>
          <p class="p-3 text-muted">No appointments today.</p>
          <?php else: ?>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Time</th>
                <th>Patient</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($todayAppts as $appt): ?>
              <tr>
                <td><?= formatTime($appt['appt_time']) ?></td>
                <td><?= sanitize($appt['patient_name']) ?></td>
                <td><?= sanitize($appt['patient_phone'] ?? '-') ?></td>
                <td>
                  <?php
                  $badges = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'];
                  ?>
                  <span class="badge badge-<?= $badges[$appt['status']] ?? 'secondary' ?>"><?= $appt['status'] ?></span>
                </td>
                <td>
                  <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= $appt['id'] ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-eye"></i> View
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>