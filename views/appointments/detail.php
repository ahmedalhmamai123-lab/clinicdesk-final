<?php
$pageTitle = 'Appointment Detail';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
$role   = Auth::role();
$badges = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'];
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Appointment #<?= $appointment['id'] ?></h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Details</h3></div>
            <div class="card-body">
              <p><strong>Patient:</strong> <?= sanitize($appointment['patient_name']) ?></p>
              <p><strong>Doctor:</strong> Dr. <?= sanitize($appointment['doctor_name']) ?></p>
              <p><strong>Specialization:</strong> <?= sanitize($appointment['specialization_name']) ?></p>
              <p><strong>Date:</strong> <?= formatDate($appointment['appt_date']) ?></p>
              <p><strong>Time:</strong> <?= formatTime($appointment['appt_time']) ?></p>
              <p><strong>Reason:</strong> <?= sanitize($appointment['reason'] ?? '-') ?></p>
              <p><strong>Status:</strong>
                <span class="badge badge-<?= $badges[$appointment['status']] ?>">
                  <?= $appointment['status'] ?>
                </span>
              </p>
              
              <?php if ($appointment['doctor_notes']): ?>
  <p><strong>Doctor Attachment / Notes:</strong> <br>
  <?php 
    // فحص مرن: إذا كان الامتداد pdf أو النص يحتوي على كلمة prescriptions أو pdf
    $isPdf = str_ends_with(strtolower($appointment['doctor_notes']), '.pdf') || str_contains(strtolower($appointment['doctor_notes']), 'pdf');
    
    if ($isPdf): 
  ?>
    <a href="<?= BASE_URL ?>?page=appointments&action=downloadDoc&id=<?= $appointment['id'] ?>" class="btn btn-sm btn-outline-danger mt-1">
      <i class="fas fa-file-pdf"></i> Download Attached PDF Report
    </a>
    <br>
    <small class="text-muted">(Stored path: <?= sanitize($appointment['doctor_notes']) ?>)</small>
  <?php else: ?>
    <?= sanitize($appointment['doctor_notes']) ?>
  <?php endif; ?>
  </p>
<?php endif; ?>
            </div>
          </div>
        </div>

        <?php if ($role === 'doctor'): ?>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Update Status</h3></div>
            <div class="card-body">
              <form method="POST" action="<?= BASE_URL ?>?page=appointments&action=updateStatus" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                <input type="hidden" name="id" value="<?= $appointment['id'] ?>">
                <div class="form-group">
                  <label>Status</label>
                  <select name="status" class="form-control">
                    <option value="confirmed"  <?= $appointment['status'] === 'confirmed'  ? 'selected' : '' ?>>Confirmed</option>
                    <option value="completed"  <?= $appointment['status'] === 'completed'  ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled"  <?= $appointment['status'] === 'cancelled'  ? 'selected' : '' ?>>Cancelled</option>
                  </select>
                </div>
                
                <div class="form-group">
                  <label>Attachment (PDF Report)</label>
                  <input type="file" name="doctor_notes" class="form-control" accept="application/pdf">
                  <small class="text-muted">Only PDF files are allowed (Max size: 3MB).</small>
                  
                  <?php if ($appointment['doctor_notes'] && str_ends_with(strtolower($appointment['doctor_notes']), '.pdf')): ?>
                    <div class="mt-2">
                      <small class="text-success"><i class="fas fa-check-circle"></i> A PDF report is already uploaded.</small>
                    </div>
                  <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-warning">Update</button>
              </form>

              <?php if ($appointment['status'] === 'completed' && !$prescription): ?>
              <hr>
              <a href="<?= BASE_URL ?>?page=prescriptions&action=add&appt_id=<?= $appointment['id'] ?>"
                class="btn btn-success btn-block">
                <i class="fas fa-plus"></i> Add Prescription
              </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($role === 'patient' && $prescription): ?>
        <div class="col-md-6">
          <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Prescription</h3></div>
            <div class="card-body">
              <p><strong>Diagnosis:</strong> <?= sanitize($prescription['diagnosis']) ?></p>
              <p><strong>Medications:</strong> <?= sanitize($prescription['medications']) ?></p>
              <?php if ($prescription['notes']): ?>
              <p><strong>Notes:</strong> <?= sanitize($prescription['notes']) ?></p>
              <?php endif; ?>
              <?php if ($prescription['file_path']): ?>
              <a href="<?= BASE_URL ?>?page=prescriptions&action=download&id=<?= $appointment['id'] ?>"
                class="btn btn-primary">
                <i class="fas fa-download"></i> Download PDF
              </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

      </div>

      <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-default">
        <i class="fas fa-arrow-left"></i> Back
      </a>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>