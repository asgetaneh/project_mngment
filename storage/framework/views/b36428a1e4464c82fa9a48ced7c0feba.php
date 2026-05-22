<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', config('app.name', 'ICT Project Management System')); ?></title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --ju-blue: #005fa9;
            --ju-gold: #ffcc00;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        header {
            border-bottom: 3px solid var(--ju-gold);
        }
        .sidebar {
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: var(--ju-blue);
            font-weight: 700;
        }
        .sidebar .nav-link:hover {
            color: var(--ju-gold);
        }
        .navbar-custom .nav-link {
            color: var(--ju-blue);
            font-weight: 600;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--ju-gold);
        }
        footer {
            background: var(--ju-blue);
        }
        .sidebar .nav-link.active {
          background-color: rgba(13,110,253,0.08);
          color: #0d6efd;
          font-weight: 600;
          border-radius: 4px;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Top Bar -->
    <div class="bg-primary text-white py-1 px-3 d-flex justify-content-between small">
        <span>ICT Project Management System</span>
        <span>ict@ju.edu.et</span>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <!-- Logo -->
            <div class="d-flex align-items-center">
                <a href="<?php echo e(url('/')); ?>">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="JU Logo" height="50" class="me-2">
                </a>
                <div>
                    <h5 class="mb-0 fw-bold text-primary">JIMMA UNIVERSITY</h5>
                    <small class="text-muted">ICT DEVELOPMENT DIRECTORATE</small>
                </div>
            </div>

            <!-- Top navigation -->
            <nav class="navbar navbar-expand-lg navbar-custom">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto fw-semibold">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(url('/')); ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>" href="<?php echo e(route('register')); ?>">Register</a>
                        </li>
                    </ul>

                    <form class="d-flex ms-3" role="search" action="<?php echo e(url()->current()); ?>" method="GET">
                        <input class="form-control me-2" name="q" type="search" placeholder="Search projects..." aria-label="Search" value="<?php echo e(request('q')); ?>">
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <?php
        // compute collapse active states for this request (always defined to avoid undefined variable errors)
        $isProjectsActive = request()->routeIs('projects.*') || request()->routeIs('projects.show') || request()->routeIs('teams.*');
        $isOrganizationActive = request()->routeIs('organization.*') || request()->routeIs('departments.*') || request()->routeIs('teams.*') || request()->routeIs('roles.*');
        $isUsersActive = request()->routeIs('users.*') || request()->routeIs('roles.*') || request()->routeIs('permissions.*');

        // main column class fallback (if not set by controller)
        $mainColClass = $mainColClass ?? (auth()->check() ? 'col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4' : 'col-12 px-md-4 py-4');
    ?>

    <div class="container-fluid flex-grow-1">
        <div class="row">

            <?php if(auth()->guard()->check()): ?>
                <!-- Sidebar -->
                <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse show">
                    <div class="p-3">
                        <ul class="nav flex-column">

                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('dashboard')); ?>"
                                   class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>

                            <!-- Projects -->
                            <li class="nav-item">
                                <a class="nav-link d-flex justify-content-between align-items-center <?php echo e($isProjectsActive ? '' : 'collapsed'); ?>"
                                   data-bs-toggle="collapse" href="#projectsMenu" role="button"
                                   aria-expanded="<?php echo e($isProjectsActive ? 'true' : 'false'); ?>">
                                    <span><i class="bi bi-kanban-fill me-2"></i> Projects</span>
                                    <i class="bi bi-caret-down-fill"></i>
                                </a>

                                <div class="collapse <?php echo e($isProjectsActive ? 'show' : ''); ?>" id="projectsMenu">
                                    <ul class="nav flex-column ms-3">
                                        <li>
                                            <a href="<?php echo e(route('projects.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('projects.index') ? 'active' : ''); ?>">
                                                All Projects
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('teams.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('teams.*') ? 'active' : ''); ?>">
                                                Teams
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Phases -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('phases.index')); ?>"
                                   class="nav-link <?php echo e(request()->routeIs('phases.*') ? 'active' : ''); ?>">
                                    <i class="bi bi-diagram-3-fill me-2"></i> Phases
                                </a>
                            </li>

                            <!-- Reports -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('reports.index')); ?>"
                                   class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                                    <i class="bi bi-bar-chart-fill me-2"></i> Reports
                                </a>
                            </li>

                            <!-- Organization -->
                            <li class="nav-item">
                                <a class="nav-link d-flex justify-content-between align-items-center <?php echo e($isOrganizationActive ? '' : 'collapsed'); ?>"
                                   data-bs-toggle="collapse" href="#organizationMenu" role="button"
                                   aria-expanded="<?php echo e($isOrganizationActive ? 'true' : 'false'); ?>">
                                    <span><i class="bi bi-people-fill me-2"></i> Organization</span>
                                    <i class="bi bi-caret-down-fill"></i>
                                </a>

                                <div class="collapse <?php echo e($isOrganizationActive ? 'show' : ''); ?>" id="organizationMenu">
                                    <ul class="nav flex-column ms-3">
                                        <li>
                                            <a href="<?php echo e(route('organization.overview')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('organization.overview') ? 'active' : ''); ?>">
                                                Overview
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('departments.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('departments.*') ? 'active' : ''); ?>">
                                                Departments
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('roles.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('roles.*') ? 'active' : ''); ?>">
                                                Roles
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('offices.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('offices.*') ? 'active' : ''); ?>">
                                                offices
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Users (collapse like Organization) -->
                            <li class="nav-item">
                                <a class="nav-link d-flex justify-content-between align-items-center <?php echo e($isUsersActive ? '' : 'collapsed'); ?>"
                                   data-bs-toggle="collapse" href="#usersMenu" role="button"
                                   aria-expanded="<?php echo e($isUsersActive ? 'true' : 'false'); ?>">
                                    <span><i class="bi bi-person-lines-fill me-2"></i> Users</span>
                                    <i class="bi bi-caret-down-fill"></i>
                                </a>

                                <div class="collapse <?php echo e($isUsersActive ? 'show' : ''); ?>" id="usersMenu">
                                    <ul class="nav flex-column ms-3">
                                        <li class="nav-item">
                                            <a href="<?php echo e(route('users.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                                                All Users
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="<?php echo e(route('roles.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('roles.*') ? 'active' : ''); ?>">
                                                Roles
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="<?php echo e(route('permissions.index')); ?>"
                                               class="nav-link <?php echo e(request()->routeIs('permissions.*') ? 'active' : ''); ?>">
                                                Permissions
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Logout -->
                            <li class="nav-item mt-3">
                                <a class="nav-link text-danger" href="<?php echo e(route('logout')); ?>"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </li>

                        </ul>
                    </div>
                </nav>

                <!-- Main content when authenticated -->
                <main class="<?php echo e($mainColClass); ?>">
                    <?php echo $__env->yieldContent('content'); ?>
                </main>
            <?php else: ?>
                <!-- Main content for guests (no sidebar) -->
                <main class="<?php echo e($mainColClass); ?>">
                    <?php echo $__env->yieldContent('content'); ?>
                </main>
            <?php endif; ?>

        </div>
    </div>

    
    <footer class="mt-auto bg-primary text-white py-2">
        <div class="container text-center">
            <small>© <?php echo e(date('Y')); ?> Jimma University ICT Directorate</small>
        </div>
    </footer>

    <!-- Bootstrap JS (bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\exersice\resources\views/layouts/app.blade.php ENDPATH**/ ?>