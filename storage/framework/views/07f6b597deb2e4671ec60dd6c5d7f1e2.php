<div class="sidebar bg-dark min-vh-100 d-none d-lg-block">
    <div class="d-flex flex-column flex-shrink-0 p-3 text-white">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>" 
                   class="nav-link <?php echo e(Request::is('admin/dashboard') ? 'active' : 'text-white'); ?>">
                    <i class="bi bi-speedometer2 me-2"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.users')); ?>" 
                   class="nav-link <?php echo e(Request::is('admin/users*') ? 'active' : 'text-white'); ?>">
                    <i class="bi bi-people me-2"></i>
                    <span class="nav-text">Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.books')); ?>" 
                   class="nav-link <?php echo e(Request::is('admin/books*') ? 'active' : 'text-white'); ?>">
                    <i class="bi bi-book me-2"></i>
                    <span class="nav-text">Books</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.borrowlist')); ?>" class="nav-link <?php echo e(Request::is('admin/borrowlist*') ? 'active' : 'text-white'); ?>">
                    <i class="bi bi-check-circle me-2"></i>
                    <span class="nav-text">Borrow List</span>
                </a>
            </li>
        </ul>
    </div>
</div> <?php /**PATH C:\laragon\www\LibraryMS\resources\views/layouts/admin-sidebar.blade.php ENDPATH**/ ?>