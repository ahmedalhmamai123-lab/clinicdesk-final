<?php
Auth::requireRole('patient');
$pageTitle = 'My Prescriptions';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">My Prescriptions</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card">
        <div class="card-body p-0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Diagnosis</th>
                <th>Download</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($prescriptions)): ?>
              <tr><td colspan="5" class="text-center text-muted">No prescriptions yet.</td></tr>
              <?php endif; ?>
              <?php foreach ($prescriptions as $pres): ?>
              <tr>
                <td>
                  <?php 
                    $docName = trim($pres['doctor_name'] ?? '');
                    // فحص ذكي لمنع تكرار كلمة Dr. في حال كانت مخزنة في قاعدة البيانات
                    $displayDocName = (stripos($docName, 'Dr.') === 0) ? $docName : 'Dr. ' . $docName;
                    echo sanitize($displayDocName);
                  ?>
                </td>
                <td><?= sanitize($pres['specialization_name']) ?></td>
                <td><?= formatDate($pres['appt_date']) ?></td>
                <td><?= sanitize(mb_substr($pres['diagnosis'], 0, 50)) ?>...</td>
                <td>
                  <?php if ($pres['file_path']): ?>
                  <a href="<?= BASE_URL ?>?page=prescriptions&action=download&id=<?= $pres['appointment_id'] ?>"
                    class="btn btn-sm btn-primary">
                    <i class="fas fa-download"></i> PDF
                  </a>
                  <?php else: ?>
                  <span class="text-muted">No file</span>
                  <?php endif; ?>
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