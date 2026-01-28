


<style>
    
        /* Clean and Interactive Navbar */
    .navbar {
        background-color: #ffffff; /* Clean white background */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        padding: 10px 0;
    }

    .navbar .container-fluid {
        max-width: 1300px; /* Widen the container slightly */
        margin: 0 auto; /* Center align */
    }

    .navbar-brand {
        font-size: 1.6rem;
        font-weight: bold;
        color: #007bff;
        transition: color 0.3s ease;
    }

    .navbar-brand:hover {
        color: #0056b3; /* Darker blue on hover */
    }

    /* Clean and Interactive Nav Links */
    .nav-link {
        font-weight: 500;
        color: #333;
        transition: color 0.3s ease, transform 0.3s ease; /* Add smooth transform */
        padding: 10px 15px;
    }

    .nav-link:hover, .nav-link.active {
        color: #007bff !important; /* Active state color */
        transform: translateY(-2px); /* Slight upward movement on hover */
    }

    /* Dropdown Styling */
    .dropdown-menu {
        min-width: 220px; /* Ensure a good width for the menu */
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        background-color: #ffffff;
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .dropdown-item:hover {
        background-color: #f1f1f1;
        color: #007bff !important;
    }

    .dropdown-item i {
        font-size: 1.2rem;
    }

    /* Interactive Card Styling for Content */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px); /* Upward movement on hover */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); /* More intense shadow */
    }

    /* Form Styling */
    .form-group label {
        font-weight: 600;
        color: #555;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #ddd;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        border-radius: 8px;
        padding: 10px 20px;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }


</style>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('home')); ?>">
            <i class="bi bi-book me-2"></i>Library System
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto nav-links">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('/') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('books*') ? 'active' : ''); ?>" href="<?php echo e(route('books')); ?>">Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('about-us') ? 'active' : ''); ?>" href="<?php echo e(route('about_us')); ?>">About Us</a>
                </li>

                <?php if(auth()->guard()->check()): ?>
                    <!-- Dropdown Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i><?php echo e(Auth::user()->name); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('profile')); ?>">
                                    <i class="bi bi-person me-2"></i>Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('borrow.history')); ?>">
                                    <i class="bi bi-book me-2"></i>Borrow History
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item text-danger fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="<?php echo e(route('login')); ?>">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Example of Interactive Card for Book -->

<?php /**PATH C:\laragon\www\LibraryMS\resources\views/layouts/user-navbar.blade.php ENDPATH**/ ?>