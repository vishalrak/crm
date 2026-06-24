<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<style>
  .active a {
  background: black;
  color: white;
}
  </style>
<!-- BEGIN SIDEBAR -->
  <div class="page-sidebar" id="main-menu">
    <!-- BEGIN MINI-PROFILE -->
    <div class="page-sidebar-wrapper scrollbar-dynamic" id="main-menu-wrapper">
      <div class="user-info-wrapper">
        <div class="profile-wrapper" style="border:solid #fff 1px;"> 
        <img src="../assets/img/admin.jpg"  alt="" data-src="../assets/img/admin.jpg" data-src-retina="../assets/img/admin.jpg" class="side-user-img" /> </div>
        <div class="user-info">
          <div class="greeting">Welcome</div>
          <div class="username">Admin</div>

        </div>
      </div>
      <!-- END MINI-PROFILE -->
      <!-- BEGIN SIDEBAR MENU -->
      <p class="menu-title">BROWSE <span class="pull-right"><a href="#" onclick="location.reload()"><i class="fa fa-refresh"></i></a></span></p>

    <ul>
  <li class="start <?= ($current == 'home.php') ? 'active' : '' ?>">
    <a href="home.php">
      <i class="icon-custom-home"></i>
      <span class="title">Dashboard</span>
    </a>
  </li>

  <li class="<?= ($current == 'manage-tickets.php') ? 'active' : '' ?>">
    <a href="manage-tickets.php">
      <span class="fa fa-ticket"></span> Manage Ticket
    </a>
  </li>

  <li class="<?= ($current == 'manage-quotes.php') ? 'active' : '' ?>">
    <a href="manage-quotes.php">
      <span class="fa fa-tasks"></span> Manage Quotes
    </a>
  </li>

  <li class="<?= ($current == 'user-access-log.php') ? 'active' : '' ?>">
    <a href="user-access-log.php">
      <span class="fa fa-users"></span> User Access Log
    </a>
  </li>

  <li class="<?= ($current == 'manage-users.php') ? 'active' : '' ?>">
    <a href="manage-users.php">
      <span class="fa fa-users"></span> Users
    </a>
  </li>

  <li class="<?= ($current == 'change-password.php') ? 'active' : '' ?>">
    <a href="change-password.php">
      <span class="fa fa-file-text-o"></span> Change Password
    </a>
  </li>
</ul>