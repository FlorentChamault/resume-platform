<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>BO CV - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">CV BO Admin</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=monitoring">
                    <i class="fas fa-fw fa-chart-line"></i>
                    <span>Monitoring</span></a>
            </li>
            <?php $unread_message_count = get_unread_message_count(); ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_messages">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Messages</span>
                    <?php if ($unread_message_count > 0): ?>
                    <span class="badge bg-danger ms-1"><?= $unread_message_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <?php $jobs_to_apply_count = get_jobs_to_apply_count(); ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_job_board">
                    <i class="fas fa-fw fa-briefcase"></i>
                    <span>Job Board</span>
                    <?php if ($jobs_to_apply_count > 0): ?>
                    <span class="badge bg-danger ms-1"><?= $jobs_to_apply_count ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <div class="sidebar-heading">Contenu</div>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_experience">
                    <i class="fas fa-fw fa-briefcase"></i>
                    <span>Experiences</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_education">
                    <i class="fas fa-fw fa-graduation-cap"></i>
                    <span>Educations</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_skill_new">
                    <i class="fas fa-fw fa-bolt"></i>
                    <span>Skills</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_projects">
                    <i class="fas fa-fw fa-folder-open"></i>
                    <span>Projects</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_competencies">
                    <i class="fas fa-fw fa-heart"></i>
                    <span>Competencies</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_life_events">
                    <i class="fas fa-fw fa-plane"></i>
                    <span>Voyages &amp; Loisirs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_profile">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_cv_profiles">
                    <i class="fas fa-fw fa-id-badge"></i>
                    <span>CV Profiles</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_colors">
                    <i class="fas fa-fw fa-palette"></i>
                    <span>Couleurs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_seo">
                    <i class="fas fa-fw fa-search"></i>
                    <span>SEO</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_templates">
                    <i class="fas fa-fw fa-swatchbook"></i>
                    <span>Templates</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=views_previews">
                    <i class="fas fa-fw fa-eye"></i>
                    <span>Preview</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-end p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <?php $topbar_admin = get_current_admin(); ?>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlspecialchars($topbar_admin->name ?? '') ?></span>
                                <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <span class="dropdown-item-text text-gray-500 small"><?= htmlspecialchars($topbar_admin->email ?? '') ?></span>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="index.php?page=views_account">
                                    <i class="fas fa-user-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon compte
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="?logout=1">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>
                </nav>
                <!-- End of Topbar -->
                <script src="../vendor/jquery/jquery.min.js"></script>
                <script src="assets/js/bootstrap.bundle.min.js"></script>
                <script src="assets/js/sidebars.js"></script>
                <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
                <script src="assets/js/sb-admin-2.min.js"></script>