<?php
Auth::requireRole('admin');
$pageTitle = 'Doctors';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0">Doctors</h1>
        </div>
        <div class="col-sm-6 text-right">
          <a href="<?= BASE_URL ?>?page=users&action=create" class="btn btn-primary">
            <i class="fas fa-user-md mr-1"></i> Add Doctor
          </a>
        </div>
      </div>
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
                <th>Name</th>
                <th>Specialization</th>
                <th>Fee</th>
                <th>Available Days</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($doctors as $doc): ?>
              <tr>
                <td>
                  <?php 
                    $docName = trim($doc['name'] ?? '');
                    // فحص ذكي لمنع تكرار كلمة Dr. إذا كانت مضافة مسبقاً في قاعدة البيانات
                    $displayDocName = (stripos($docName, 'Dr.') === 0) ? $docName : 'Dr. ' . $docName;
                    echo sanitize($displayDocName);
                  ?>
                </td>
                <td><?= sanitize($doc['specialization_name']) ?></td>
                <td>$<?= number_format($doc['consultation_fee'], 2) ?></td>
                <td>
                  <?php 
                    $days = $doc['available_days'] ?? '';
                    echo empty($days) || $days === '0' ? '<span class="text-danger">Not Available</span>' : sanitize($days);
                  ?>
                </td>
                <td>
                  <span class="badge badge-<?= $doc['is_active'] ? 'success' : 'secondary' ?>">
                    <?= $doc['is_active'] ? 'Active' : 'Inactive' ?>
                  </span>
                </td>
                <td>
                  <a href="<?= BASE_URL ?>?page=doctors&action=edit&id=<?= $doc['id'] ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-edit"></i> Edit
                  </a>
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
              <a class="page-link" href="?page=doctors&page_num=<?= $paginator->currentPage() - 1 ?>">«</a>
            </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
            <li class="page-item <?= $i === $paginator->currentPage() ? 'active' : '' ?>">
              <a class="page-link" href="?page=doctors&page_num=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            <?php if ($paginator->hasNext()): ?>
            <li class="page-item">
              <a class="page-link" href="?page=doctors&page_num=<?= $paginator->currentPage() + 1 ?>">»</a>
            </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>