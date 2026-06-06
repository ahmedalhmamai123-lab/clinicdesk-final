<?php
Auth::requireRole('admin');
$pageTitle = 'Reports';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Reports</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Filter</h3></div>
        <div class="card-body">
          <form method="GET" action="<?= BASE_URL ?>">
            <input type="hidden" name="page" value="reports">
            <div class="row">
              <div class="col-md-3">
                <label>Start Date <span class="text-danger">*</span></label>
                <input type="date" name="start_date" class="form-control"
                  value="<?= sanitize($_GET['start_date'] ?? '') ?>" required>
              </div>
              <div class="col-md-3">
                <label>End Date <span class="text-danger">*</span></label>
                <input type="date" name="end_date" class="form-control"
                  value="<?= sanitize($_GET['end_date'] ?? '') ?>" required>
              </div>
              <div class="col-md-3">
                <label>Doctor</label>
                <select name="doctor_id" class="form-control">
                  <option value="">All Doctors</option>
                  <?php foreach ($allDoctors as $doc): ?>
                    <?php 
                      // تصفية ذكية لحماية القائمة: التأكد من أن الحساب المسحوب يمثل طبيبًا فعليًا
                      $docName = trim($doc['name'] ?? '');
                      // إذا كان الاسم يحتوي على Admin أو Patient، يتم تخطيه لضمان نظافة التقرير
                      if (stripos($docName, 'admin') !== false || stripos($docName, 'patient') !== false) {
                          continue;
                      }
                      // إضافة اللقب الاحترافي إذا لم يكن موجوداً مسبقاً بالاسم
                      $displayName = (stripos($docName, 'Dr.') === 0) ? $docName : 'Dr. ' . $docName;
                    ?>
                    <option value="<?= $doc['id'] ?>" <?= ($_GET['doctor_id'] ?? '') == $doc['id'] ? 'selected' : '' ?>>
                      <?= sanitize($displayName) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="">All</option>
                  <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                  <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12">
                <button type="submit" class="btn btn-primary">Generate Report</button>
                <?php if (!empty($results)): ?>
                <a href="<?= BASE_URL ?>?page=reports&start_date=<?= urlencode($_GET['start_date'] ?? '') ?>&end_date=<?= urlencode($_GET['end_date'] ?? '') ?>&doctor_id=<?= $_GET['doctor_id'] ?? '' ?>&status=<?= $_GET['status'] ?? '' ?>&export=csv"
                  class="btn btn-success ml-2">
                  <i class="fas fa-download"></i> Export CSV
                </a>
                <?php endif; ?>
              </div>
            </div>
          </form>
        </div>
      </div>

      <?php if (!empty($results)): ?>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Results: <?= count($results) ?> appointment(s)</h3>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Reason</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($results as $row): ?>
              <?php $badges = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger']; ?>
              <?php 
                $rowDocName = trim($row['doctor_name'] ?? '');
                $displayRowDocName = (stripos($rowDocName, 'Dr.') === 0) ? $rowDocName : 'Dr. ' . $rowDocName;
              ?>
              <tr>
                <td><?= sanitize($row['patient_name']) ?></td>
                <td><?= sanitize($displayRowDocName) ?></td>
                <td><?= sanitize($row['specialization_name']) ?></td>
                <td><?= formatDate($row['appt_date']) ?></td>
                <td><?= formatTime($row['appt_time']) ?></td>
                <td><span class="badge badge-<?= $badges[$row['status']] ?>"><?= $row['status'] ?></span></td>
                <td><?= sanitize($row['reason'] ?? '-') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer">
          <strong>Summary:</strong>
          <?php foreach ($summary as $status => $count): ?>
          <span class="badge badge-<?= ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'][$status] ?? 'secondary' ?> ml-2">
            <?= ucfirst($status) ?>: <?= $count ?>
          </span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>