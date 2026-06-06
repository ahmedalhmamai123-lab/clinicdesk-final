<?php
Auth::requireRole('admin');
$pageTitle = 'Users';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Users</h1></div>
        <div class="col-sm-6 text-right">
          <a href="<?= BASE_URL ?>?page=users&action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add User
          </a>
        </div>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <!-- Filter -->
      <div class="card">
        <div class="card-body">
          <form method="GET" action="<?= BASE_URL ?>">
            <input type="hidden" name="page" value="users">
            <div class="row">
              <div class="col-md-4">
                <select name="role" class="form-control">
                  <option value="">All Roles</option>
                  <option value="admin"   <?= ($_GET['role'] ?? '') === 'admin'   ? 'selected' : '' ?>>Admin</option>
                  <option value="doctor"  <?= ($_GET['role'] ?? '') === 'doctor'  ? 'selected' : '' ?>>Doctor</option>
                  <option value="patient" <?= ($_GET['role'] ?? '') === 'patient' ? 'selected' : '' ?>>Patient</option>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-default">Filter</button>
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
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td><?= sanitize($u['name']) ?></td>
                <td><?= sanitize($u['email']) ?></td>
                <td><span class="badge badge-<?= $u['role'] === 'admin' ? 'danger' : ($u['role'] === 'doctor' ? 'info' : 'success') ?>"><?= $u['role'] ?></span></td>
                <td><?= sanitize($u['phone'] ?? '-') ?></td>
                <td>
                  <span class="badge badge-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                    <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                  </span>
                </td>
                <td>
                  <a href="<?= BASE_URL ?>?page=users&action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-edit"></i>
                  </a>
                  <?php if ($u['id'] !== Auth::currentUser()['id']): ?>
                  <form method="POST" action="<?= BASE_URL ?>?page=users&action=toggle" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-<?= $u['is_active'] ? 'warning' : 'success' ?>">
                      <i class="fas fa-<?= $u['is_active'] ? 'ban' : 'check' ?>"></i>
                    </button>
                  </form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
          <ul class="pagination pagination-sm m-0 float-right">
            <?php if ($paginator->hasPrev()): ?>
            <li class="page-item">
              <a class="page-link" href="?page=users&page_num=<?= $paginator->currentPage() - 1 ?>&role=<?= $_GET['role'] ?? '' ?>">«</a>
            </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
            <li class="page-item <?= $i === $paginator->currentPage() ? 'active' : '' ?>">
              <a class="page-link" href="?page=users&page_num=<?= $i ?>&role=<?= $_GET['role'] ?? '' ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
           <?php if ($paginator->hasNext()): ?>
            <li class="page-item">
              <a class="page-link" href="?page=users&page_num=<?= $paginator->currentPage() + 1 ?>&role=<?= $_GET['role'] ?? '' ?>">»</a>
            </li>
            <?php endif; ?>
          </ul>
        </div>

      </div>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>