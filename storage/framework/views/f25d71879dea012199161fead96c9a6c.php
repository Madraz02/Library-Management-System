<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <i class="bi bi-book me-2"></i>
            <span class="d-none d-sm-inline">Library Management System</span>
            <span class="d-inline d-sm-none">LMS</span>
        </a>

        <!-- Mobile Toggle Button -->
        <div class="d-flex align-items-center">
            <!-- Mobile Search Toggle -->
            <button class="btn btn-link text-light d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#searchCollapse">
                <i class="bi bi-search"></i>
            </button>
            
            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <!-- Collapsible Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('admin/dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="bi bi-speedometer2 me-2 d-lg-none"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('admin/users*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users')); ?>">
                        <i class="bi bi-people me-2 d-lg-none"></i>Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('admin/books*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.books')); ?>">
                        <i class="bi bi-book me-2 d-lg-none"></i>Books
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.borrowlist')); ?>" class="nav-link <?php echo e(Request::is('admin/borrowlist*') ? 'active' : 'text-white'); ?>">
                        <i class="bi bi-book me-2 d-lg-none"></i>Borrow List
                    </a>
                </li>
            </ul>

            <!-- User Menu -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i>
                    <span class="d-none d-lg-inline">Welcome, Admin</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Mobile Search Collapse -->
        <div class="collapse w-100" id="searchCollapse">
            <form class="d-flex mt-3 d-lg-none">
                <input class="form-control me-2" type="search" placeholder="Search...">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav><?php /**PATH C:\laragon\www\LibraryMS\resources\views/layouts/admin-navbar.blade.php ENDPATH**/ ?>