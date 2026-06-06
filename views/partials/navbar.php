<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
    </li>
  </ul>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <span class="nav-link">
        <i class="fas fa-user mr-1"></i>
        <?= sanitize(Auth::currentUser()['name']) ?>
        <span class="badge badge-<?= Auth::role() === 'admin' ? 'danger' : (Auth::role() === 'doctor' ? 'info' : 'success') ?> ml-1">
          <?= Auth::role() ?>
        </span>
      </span>
    </li>
    <li class="nav-item">
      <form method="POST" action="<?= BASE_URL ?>?page=auth&action=logout" class="d-inline">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
        <button type="submit" class="nav-link btn btn-link">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </li>
  </ul>
</nav>