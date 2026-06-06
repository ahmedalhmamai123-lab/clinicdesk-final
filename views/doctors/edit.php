<?php
Auth::requireRole('admin', 'doctor');
$pageTitle = 'Edit Doctor';
require_once __DIR__ . '/../../views/partials/header.php';
require_once __DIR__ . '/../../views/partials/navbar.php';
require_once __DIR__ . '/../../views/partials/sidebar.php';
$activeDays = explode(',', $doctor['available_days'] ?? '');
?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Edit Doctor: <?= sanitize($doctor['name']) ?></h1>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">

      <?php require_once __DIR__ . '/../../views/partials/alerts.php'; ?>

      <div class="card card-info">
        <div class="card-header"><h3 class="card-title">Doctor Profile</h3></div>
        <form method="POST" action="<?= BASE_URL ?>?page=doctors&action=edit&id=<?= $doctor['id'] ?>" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
          <div class="card-body">

            <div class="form-group">
              <label>Doctor Name</label>
              <input type="text" name="name" class="form-control" value="<?= sanitize($doctor['name']) ?>" required>
            </div>

            <div class="form-group">
              <label>Phone Number</label>
              <input type="text" name="phone" class="form-control" value="<?= sanitize($doctor['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
              <label>Specialization</label>
              <select name="specialization_id" class="form-control">
                <?php foreach ($specs as $spec): ?>
                <option value="<?= $spec['id'] ?>" <?= $spec['id'] == $doctor['specialization_id'] ? 'selected' : '' ?>>
                  <?= sanitize($spec['name']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label>Consultation Fee ($)</label>
              <input type="number" name="consultation_fee" class="form-control"
                step="0.01" value="<?= $doctor['consultation_fee'] ?>">
            </div>

            <div class="form-group">
              <label>Bio</label>
              <textarea name="bio" class="form-control" rows="4"><?= sanitize($doctor['bio'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
              <label>Available Days</label><br>
              <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="available_days[]"
                  value="<?= $day ?>" <?= in_array($day, $activeDays) ? 'checked' : '' ?>>
                <label class="form-check-label"><?= $day ?></label>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="form-group">
              <label>Profile Photo (JPEG/PNG, max 1MB)</label>
              <?php if (!empty($doctor['avatar'])): ?>
              <div class="mb-2">
                <img src="<?= BASE_URL . sanitize($doctor['avatar']) ?>"
                  width="80" class="img-thumbnail">
              </div>
              <?php endif; ?>
              <input type="file" name="photo" class="form-control-file" accept="image/jpeg,image/png">
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-info">Save Changes</button>
            <a href="<?= BASE_URL ?>?page=doctors" class="btn btn-default ml-2">Cancel</a>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>