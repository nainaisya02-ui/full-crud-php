<?php
include 'config/app.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard</title>

   <!-- DataTables -->
  <link rel="stylesheet" href="assets-template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets-template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets-template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <link rel="stylesheet" href="assets-template/plugins/fontawesome-free/css/all.min.css">

  <link rel="stylesheet" href="assets-template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

  <link rel="stylesheet" href="assets-template/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

  <link rel="stylesheet" href="assets-template/plugins/jqvmap/jqvmap.min.css">

  <link rel="stylesheet" href="assets-template/dist/css/adminlte.min.css">

  <link rel="stylesheet" href="assets-template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

  <link rel="stylesheet" href="assets-template/plugins/daterangepicker/daterangepicker.css">

  <link rel="stylesheet" href="assets-template/plugins/summernote/summernote-bs4.min.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link" data-widget="pushmenu" href="#">
<i class="fas fa-bars"></i>
</a>
</li>

<li class="nav-item d-none d-sm-inline-block">
<a href="index.php" class="nav-link">Home</a>
</li>

<li class="nav-item d-none d-sm-inline-block">
<a href="#" class="nav-link">Contact</a>
</li>
</ul>


<ul class="navbar-nav ml-auto">

<li class="nav-item">
<a class="nav-link" data-widget="navbar-search" href="#">
<i class="fas fa-search"></i>
</a>
</li>


<li class="nav-item dropdown">

<a class="nav-link" data-toggle="dropdown" href="#">
<i class="far fa-bell"></i>
<span class="badge badge-warning navbar-badge">
15
</span>
</a>

<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

<span class="dropdown-item dropdown-header">
15 Notifications
</span>

<a href="#" class="dropdown-item">
<i class="fas fa-envelope mr-2"></i>
4 new messages
</a>

<a href="#" class="dropdown-item">
<i class="fas fa-users mr-2"></i>
8 friend requests
</a>

</div>

</li>


<li class="nav-item">
<a class="nav-link" data-widget="fullscreen" href="#">
<i class="fas fa-expand-arrows-alt"></i>
</a>
</li>

</ul>

</nav>
<!-- /.navbar -->


<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">


<a href="index.php" class="brand-link">

<img src="assets-template/dist/img/AdminLTELogo.png"
class="brand-image img-circle elevation-3">

<span class="brand-text font-weight-light">
AdminLTE 3
</span>

</a>



<div class="sidebar">

<!-- Sidebar Search -->
<div class="form-inline mt-2">
  <div class="input-group" data-widget="sidebar-search">

    <input 
      class="form-control form-control-sidebar" 
      type="search" 
      placeholder="Search" 
      aria-label="Search">

    <div class="input-group-append">
      <button class="btn btn-sidebar">
        <i class="fas fa-search fa-fw"></i>
      </button>
    </div>

  </div>
</div>
<!-- End Sidebar Search -->


<div class="user-panel mt-3 pb-3 mb-3 d-flex">

<div class="image">

<img src="assets-template/dist/img/user2-160x160.jpg"
class="img-circle elevation-2">

</div>


<div class="info">

<a href="#" class="d-block">
Admin
</a>

</div>


</div>



<nav class="mt-2">

<ul class="nav nav-pills nav-sidebar flex-column">


<li class="nav-header">
Daftar Menu
</li>


<li class="nav-item">

<a href="data-barang.php" class="nav-link">

<i class="nav-icon fas fa-box"></i>

<p>
Data Barang
</p>

</a>

</li>


<li class="nav-item">

<a href="data-mahasiswa.php" class="nav-link">

<i class="nav-icon fas fa-user-graduate"></i>

<p>
Data Mahasiswa
</p>

</a>

</li>

 <li class="nav-item">
        <a href="crud-modal.php" class="nav-link">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>Data Mahasiswa</p>
        </a>
    </li>


<li class="nav-item">

<a href="logout.php" class="nav-link">

<i class="nav-icon fas fa-sign-out-alt"></i>

<p>
Logout
</p>

</a>

</li>


</ul>

</nav>


</div>

</aside>