<?php
$pageTitle = 'Appointments';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
$role = Auth::role();
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Appointments</h1></div>
        <?php if ($role === 'patient'): ?>
        <div class="col-sm-6 text-right">
          <a href="<?= BASE_URL ?>?page=appointments&action=book" class="btn btn-primary">
            <i class="fas fa-plus"></i> Book Appointment
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <!-- Today's Schedule for Doctor -->
      <?php if ($role === 'doctor' && !empty($todayAppts)): ?>
      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Today's Schedule</h3></div>
        <div class="card-body p-0">
          <table class="table table-sm table-striped">
            <thead>
              <tr><th>Time</th><th>Patient</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($todayAppts as $appt): ?>
              <tr>
                <td><?= formatTime($appt['appt_time']) ?></td>
                <td><?= sanitize($appt['patient_name']) ?></td>
                <td>
                  <?php $badges = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger']; ?>
                  <span class="badge badge-<?= $badges[$appt['status']] ?>"><?= $appt['status'] ?></span>
                </td>
                <td>
                  <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= $appt['id'] ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-eye"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Filters -->
      <div class="card">
        <div class="card-body">
          <form method="GET" action="<?= BASE_URL ?>">
            <input type="hidden" name="page" value="appointments">
            <div class="row">
              <div class="col-md-3">
                <select name="status" class="form-control">
                  <option value="">All Statuses</option>
                  <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                  <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3">
                <input type="date" name="start_date" class="form-control"
                  value="<?= sanitize($_GET['start_date'] ?? '') ?>" placeholder="From">
              </div>
              <div class="col-md-3">
                <input type="date" name="end_date" class="form-control"
                  value="<?= sanitize($_GET['end_date'] ?? '') ?>" placeholder="To">
              </div>
              <?php if ($role === 'admin'): ?>
              <div class="col-md-3">
                <select name="doctor_id" class="form-control">
                  <option value="">All Doctors</option>
                  <?php foreach ($allDoctors as $doc): ?>
                  <option value="<?= $doc['id'] ?>" <?= ($_GET['doctor_id'] ?? '') == $doc['id'] ? 'selected' : '' ?>>
                    <?= sanitize($doc['name']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php endif; ?>
              <div class="col-md-2 mt-2">
                <button type="submit" class="btn btn-default">Filter</button>
                <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-link">Clear</a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-body p-0">
          <table class="table table-striped">
            <thead>
              <tr>
                <?php if ($role === 'admin'): ?>
                <th>Patient</th>
                <?php endif; ?>
                <?php if ($role === 'doctor'): ?>
                <th>Patient</th>
                <?php else: ?>
                <th>Doctor</th>
                 <th>Specialization</th>
                  <?php endif; ?>
                
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($appointments)): ?>
              <tr><td colspan="7" class="text-center text-muted">No appointments found.</td></tr>
              <?php endif; ?>
              <?php foreach ($appointments as $appt): ?>
              <?php
              $badges = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'];
              ?>
              <tr>
                <?php if ($role === 'admin'): ?>
                <td><?= sanitize($appt['patient_name']) ?></td>
                <?php endif; ?>
                <?php if ($role === 'doctor'): ?>
<td><?= sanitize($appt['patient_name'] ?? '-') ?></td>
<?php else: ?>
<td><?= sanitize($appt['doctor_name'] ?? '-') ?></td>
<td><?= sanitize($appt['specialization_name'] ?? '-') ?></td>
<?php endif; ?>
                <td><?= formatDate($appt['appt_date']) ?></td>
                <td><?= formatTime($appt['appt_time']) ?></td>
                <td><span class="badge badge-<?= $badges[$appt['status']] ?? 'secondary' ?>"><?= $appt['status'] ?></span></td>
                <td>
                  <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= $appt['id'] ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-eye"></i>
                  </a>
                  <?php if ($role === 'patient' && $appt['status'] === 'pending'): ?>
                  <form method="POST" action="<?= BASE_URL ?>?page=appointments&action=update_status" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="id" value="<?= $appt['id'] ?>">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn btn-sm btn-danger"
                      onclick="return confirm('Cancel this appointment?')">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer">
          <ul class="pagination pagination-sm m-0 float-right">
            <?php if ($paginator->hasPrev()): ?>
            <li class="page-item">
              <a class="page-link" href="?page=appointments&page_num=<?= $paginator->currentPage() - 1 ?>&status=<?= $_GET['status'] ?? '' ?>">«</a>
            </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
            <li class="page-item <?= $i === $paginator->currentPage() ? 'active' : '' ?>">
              <a class="page-link" href="?page=appointments&page_num=<?= $i ?>&status=<?= $_GET['status'] ?? '' ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            <?php if ($paginator->hasNext()): ?>
            <li class="page-item">
              <a class="page-link" href="?page=appointments&page_num=<?= $paginator->currentPage() + 1 ?>&status=<?= $_GET['status'] ?? '' ?>">»</a>
            </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>