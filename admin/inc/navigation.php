<style>
  /* --- Dark Sidebar with Purple Accent --- */
  .main-sidebar {
    background: linear-gradient(180deg, #0f0f1e 0%, #1a1a2e 100%);
    color: #e0e0e0;
    box-shadow: 2px 0 12px rgba(0, 0, 0, 0.5);
    border-right: 1px solid rgba(255, 255, 255, 0.05);
  }

  /* Brand Header */
  .main-sidebar .brand-link {
    background: linear-gradient(90deg, #7b5cff, #9f7bff);
    color: #fff !important;
    font-weight: 600;
    letter-spacing: 0.6px;
    padding: 14px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
  }
  .main-sidebar .brand-link:hover {
    background: linear-gradient(90deg, #9f7bff, #b28fff);
  }
  .main-sidebar .brand-image {
    border: 2px solid #fff;
  }

  /* Navigation */
  .nav-sidebar > .nav-item > .nav-link {
    color: #cbd5e1;
    border-radius: 10px;
    margin: 3px 10px;
    transition: all 0.25s ease;
    font-weight: 500;
  }

  .nav-sidebar > .nav-item > .nav-link:hover {
    background: rgba(156, 115, 255, 0.15);
    color: #c084fc;
    transform: translateX(4px);
  }

  .nav-sidebar > .nav-item > .nav-link.active {
    background: linear-gradient(90deg, #7b5cff, #9f7bff);
    color: #fff;
    box-shadow: 0 2px 10px rgba(156, 115, 255, 0.4);
  }

  .nav-sidebar .nav-icon {
    color: inherit;
    margin-right: 10px;
  }

  /* Scrollbar */
  .sidebar::-webkit-scrollbar {
    width: 6px;
  }
  .sidebar::-webkit-scrollbar-thumb {
    background-color: #4c1d95;
    border-radius: 4px;
  }

  .sidebar a {
    text-decoration: none !important;
  }
</style>

<!-- Modern Dark Purple Sidebar -->
<aside class="main-sidebar sidebar-dark elevation-4 sidebar-no-expand">
  <!-- Brand Logo -->
  <a href="<?php echo base_url ?>admin" class="brand-link">
    <img src="<?php echo validate_image($_settings->info('logo'))?>" alt="Logo" class="brand-image img-circle elevation-3">
    <span class="brand-text"><?php echo $_settings->info('short_name') ?></span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
          <a href="./" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if($_settings->userdata('type') == 3): ?>
          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=employees/records&id=<?php echo $_settings->userdata('id') ?>" class="nav-link nav-records">
              <i class="nav-icon fas fa-id-card"></i>
              <p>My Records</p>
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=employees" class="nav-link nav-employees">
              <i class="nav-icon fas fa-user-friends"></i>
              <p>Employees List</p>
            </a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a href="<?php echo base_url ?>admin/?page=leave_applications" class="nav-link nav-leave_applications">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Application List</p>
          </a>
        </li>

        <?php if($_settings->userdata('type') != 3): ?>
          <?php if($_settings->userdata('type') == 1): ?>
            <li class="nav-item">
              <a href="<?php echo base_url ?>admin/?page=maintenance/department" class="nav-link nav-maintenance_department">
                <i class="nav-icon fas fa-building"></i>
                <p>Department List</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo base_url ?>admin/?page=maintenance/designation" class="nav-link nav-maintenance_designation">
                <i class="nav-icon fas fa-th-list"></i>
                <p>Designation List</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo base_url ?>admin/?page=maintenance/leave_type" class="nav-link nav-maintenance_leave_type">
                <i class="nav-icon fas fa-list"></i>
                <p>Leave Type List</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo base_url ?>admin/?page=user/list" class="nav-link nav-user_list">
                <i class="nav-icon fas fa-users"></i>
                <p>User List</p>
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-item">
            <a href="<?php echo base_url ?>admin/?page=reports" class="nav-link nav-reports">
              <i class="nav-icon fas fa-file"></i>
              <p>Reports</p>
            </a>
          </li>

          <?php if($_settings->userdata('type') == 1): ?>
            <li class="nav-item">
              <a href="<?php echo base_url ?>admin/?page=system_info" class="nav-link nav-system_info">
                <i class="nav-icon fas fa-cogs"></i>
                <p>Settings</p>
              </a>
            </li>
          <?php endif; ?>
        <?php endif; ?>

      </ul>
    </nav>
  </div>
</aside>

<script>
  $(document).ready(function(){
    var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
    page = page.split('/').join('_');
    if($('.nav-link.nav-'+page).length > 0){
      $('.nav-link.nav-'+page).addClass('active');
    }
  });
</script>
