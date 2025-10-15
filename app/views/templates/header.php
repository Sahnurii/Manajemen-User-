<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $data['judul'] ?? 'Manajemen User'; ?> - Aplikasi</title>

    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/Logo.png" width="30" height="30">

    <link href="<?= BASEURL; ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">

    <link href="<?= BASEURL; ?>/css/sb-admin-2.min.css" rel="stylesheet">
    <!-- <link href="<?= BASEURL; ?>/css/style.css" rel="stylesheet"> -->

    <link href="<?= BASEURL; ?>/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= BASEURL; ?>/dashboard">
                <div class="sidebar-brand-icon">
                    <img src="<?= BASEURL; ?>/img/Logo.png" alt="Logo" width="30" height="40">
                </div>
                <div class="sidebar-brand-text mx-2">Manajemen User</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : ''; ?>">
                <a class="nav-link" href="<?= BASEURL; ?>/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <?php if (hasRole(['superadmin', 'admin'])): ?>
                <li class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'user') !== false) ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= BASEURL; ?>/users">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Data User</span></a>
                </li>
            <?php endif; ?>

            <?php if (hasRole(['superadmin', 'admin', 'validator', 'operator'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASEURL; ?>/logs">
                        <i class="fas fa-list"></i>
                        <span>Log Aktivitas</span>
                    </a>
                </li>
            <?php endif; ?>


            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <!-- User Info -->
                        <div class="d-flex justify-content-center align-items-center">
                            <span class="mr-2"></span>
                            <?php $tgl = date('Y-m-d'); ?>
                            <span><b><?= htmlspecialchars($data['role'] ?? ($_SESSION['role'] ?? 'Guest')); ?> |</b></span>
                        </div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    Halo, <strong><?= $_SESSION['email'] ?? 'Guest'; ?></strong>
                                </span>
                                <img class="img-profile rounded-circle" src="<?= BASEURL; ?>/img/undraw_profile_1.svg">
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?= BASEURL; ?>/profile">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profil Saya
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item logout-btn" href="#" data-url="<?= BASEURL; ?>/auth/logout">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->