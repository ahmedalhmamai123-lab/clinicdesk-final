<?php
Auth::requireRole('patient');
$pageTitle = 'Book Appointment';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Book Appointment</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Appointment Details</h3></div>
        <form method="POST" action="<?= BASE_URL ?>?page=appointments&action=book">
          <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
          <div class="card-body">

            <div class="form-group">
              <label>Select Doctor</label>
              <select name="doctor_id" class="form-control" id="doctorSelect" required>
                <option value="">-- Choose Doctor --</option>
                <?php foreach ($doctors as $doc): ?>
                <option value="<?= $doc['id'] ?>"
                  data-days="<?= sanitize($doc['available_days']) ?>"
                  data-fee="<?= $doc['consultation_fee'] ?>">
                  Dr. <?= sanitize($doc['name']) ?> — <?= sanitize($doc['specialization_name']) ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small id="doctorInfo" class="text-muted"></small>
            </div>

            <div class="form-group">
              <label>Preferred Date</label>
              <input type="date" name="appt_date" class="form-control"
                min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
              <label>Time Slot</label>
              <select name="appt_time" class="form-control" required>
                <?php
                $slots = [];
                for ($h = 9; $h <= 15; $h++) {
                    $slots[] = sprintf('%02d:00', $h);
                    $slots[] = sprintf('%02d:30', $h);
                }
                $slots[] = '16:00';
                foreach ($slots as $slot): ?>
                <option value="<?= $slot ?>"><?= $slot ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label>Reason for Visit</label>
              <input type="text" name="reason" class="form-control" maxlength="255">
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Book Appointment</button>
            <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-default ml-2">Cancel</a>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
<script>
document.getElementById('doctorSelect').addEventListener('change', function() {
  var opt = this.options[this.selectedIndex];
  var days = opt.getAttribute('data-days');
  var fee  = opt.getAttribute('data-fee');
  if (days) {
    document.getElementById('doctorInfo').textContent =
      'Available: ' + days + ' | Fee: $' + fee;
  } else {
    document.getElementById('doctorInfo').textContent = '';
  }
});
</script>