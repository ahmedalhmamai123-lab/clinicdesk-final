<?php
Auth::requireRole('doctor');
$pageTitle = 'Add Prescription';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Add Prescription</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card card-success">
        <div class="card-header"><h3 class="card-title">
          Patient: <?= sanitize($appointment['patient_name']) ?> —
          <?= formatDate($appointment['appt_date']) ?>
        </h3></div>
        <form method="POST"
          action="<?= BASE_URL ?>?page=prescriptions&action=add&appt_id=<?= $appointment['id'] ?>"
          enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
          <div class="card-body">

            <div class="form-group">
              <label>Diagnosis <span class="text-danger">*</span></label>
              <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
              <label>Medications <span class="text-danger">*</span></label>
              <textarea name="medications" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
              <label>Notes</label>
              <textarea name="notes" class="form-control" rows="2"></textarea>
            </div>

            <div class="form-group">
              <label>Prescription PDF (optional, max 3MB)</label>
              <input type="file" name="prescription_file" class="form-control-file" accept="application/pdf">
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-success">Save Prescription</button>
            <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= $appointment['id'] ?>"
              class="btn btn-default ml-2">Cancel</a>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>