<?php
Auth::requireRole('admin');
$pageTitle = 'Edit User';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Edit User</h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Edit: <?= sanitize($user['name']) ?></h3></div>
        <form method="POST" action="<?= BASE_URL ?>?page=users&action=edit&id=<?= $user['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
          <div class="card-body">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
            </div>
            <div class="form-group">
              <label>Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label>Role</label>
              <input type="text" class="form-control" value="<?= sanitize($user['role']) ?>" disabled>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="<?= BASE_URL ?>?page=users" class="btn btn-default ml-2">Cancel</a>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>