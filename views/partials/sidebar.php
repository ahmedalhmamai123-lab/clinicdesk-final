<?php $role = Auth::role(); $current = $_GET['page'] ?? ''; ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?= BASE_URL ?>?page=dashboard" class="brand-link">
    <span class="brand-text font-weight-light"><strong>Clinic</strong>Desk</span>
  </a>
  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=dashboard" class="nav-link <?= $current === 'dashboard' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if ($role === 'admin'): ?>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=users" class="nav-link <?= $current === 'users' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users"></i>
            <p>Users</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=doctors" class="nav-link <?= $current === 'doctors' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-user-md"></i>
            <p>Doctors</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=specializations" class="nav-link <?= $current === 'specializations' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-stethoscope"></i>
            <p>Specializations</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=appointments" class="nav-link <?= $current === 'appointments' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-calendar-check"></i>
            <p>Appointments</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=reports" class="nav-link <?= $current === 'reports' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-chart-bar"></i>
            <p>Reports</p>
          </a>
        </li>
        <?php endif; ?>

        <?php if ($role === 'doctor'): ?>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=appointments" class="nav-link <?= $current === 'appointments' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-calendar-check"></i>
            <p>My Schedule</p>
          </a>
        </li>
        <?php endif; ?>

        <?php if ($role === 'patient'): ?>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=appointments&action=book" class="nav-link <?= $current === 'appointments' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-calendar-plus"></i>
            <p>Book Appointment</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=appointments" class="nav-link">
            <i class="nav-icon fas fa-list"></i>
            <p>My Appointments</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= BASE_URL ?>?page=prescriptions" class="nav-link <?= $current === 'prescriptions' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-file-medical"></i>
            <p>My Prescriptions</p>
          </a>
        </li>
        <?php endif; ?>

      </ul>
    </nav>
  </div>
</aside>