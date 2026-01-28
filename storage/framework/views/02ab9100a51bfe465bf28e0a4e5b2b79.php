<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - Library System</title>
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo e(asset('image/android-chrome-192x192.png')); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo e(asset('image/android-chrome-512x512.png')); ?>">

    <!-- jQuery first, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
        .sidebar {
            width: 250px;
            position: fixed;
            top: 56px;
            bottom: 0;
            left: 0;
            transition: width 0.3s ease;
            background: #212529;
        }
        
        .sidebar .nav-link {
            color: #e9ecef !important;
            padding: 0.75rem 1rem;
            margin: 4px 8px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link i {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            margin-right: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover:not(.active) {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link:hover:not(.active) i {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            background: transparent !important;
            color: #fff !important;
        }

        .sidebar .nav-link.active i {
            background: #0d6efd;
            color: white;
        }
        
        .sidebar.minimized {
            width: 60px;
        }

        .sidebar.minimized .nav-text {
            display: none;
        }

        .sidebar.minimized .nav-link {
            padding: 0.75rem 0;
            margin: 4px auto;
            width: 40px;
            justify-content: center;
        }

        .sidebar.minimized .nav-link i {
            margin-right: 0;
        }

        /* Main content adjustments */
        .main-content {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 60px;
        }

        /* Toggle button styling */
        .toggle-sidebar {
            position: fixed;
            left: 250px;
            top: 70px;
            z-index: 1000;
            transition: left 0.3s ease;
            background: #2c3034;
            color: #e9ecef;
            border: none;
            border-radius: 0 8px 8px 0;
            padding: 8px;
            width: 24px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-sidebar.minimized {
            left: 60px;
        }

        .toggle-sidebar:hover {
            background: #373b3e;
            color: white;
        }

        /* Mobile adjustments */
        @media (max-width: 991.98px) {
            .sidebar {
                left: -250px;
                z-index: 1000;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }

            .toggle-sidebar {
                display: none;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php echo $__env->make('layouts.admin-navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <button class="toggle-sidebar">
        <i class="bi bi-chevron-left"></i>
    </button>

    <div class="d-flex">
        <?php echo $__env->make('layouts.admin-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        
        <main class="main-content flex-grow-1 p-4">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Check for saved state
            const sidebarState = localStorage.getItem('sidebarState');
            if (sidebarState === 'minimized') {
                $('.sidebar').addClass('minimized');
                $('.main-content').addClass('expanded');
                $('.toggle-sidebar').addClass('minimized');
                $('.toggle-sidebar i').addClass('bi-chevron-right').removeClass('bi-chevron-left');
            }

            // Toggle sidebar
            $('.toggle-sidebar').click(function() {
                $('.sidebar').toggleClass('minimized');
                $('.main-content').toggleClass('expanded');
                $('.toggle-sidebar').toggleClass('minimized');
                $('.toggle-sidebar i').toggleClass('bi-chevron-left bi-chevron-right');
                
                // Save state
                const isMinimized = $('.sidebar').hasClass('minimized');
                localStorage.setItem('sidebarState', isMinimized ? 'minimized' : 'expanded');
            });

            // Mobile sidebar toggle
            $('.navbar-toggler').click(function() {
                $('.sidebar').toggleClass('show');
            });

            // Hide sidebar when clicking outside on mobile
            $(document).click(function(event) {
                const sidebar = $('.sidebar');
                const navbarToggler = $('.navbar-toggler');
                
                if (!sidebar.is(event.target) && 
                    !navbarToggler.is(event.target) && 
                    !sidebar.has(event.target).length && 
                    !navbarToggler.has(event.target).length) {
                    sidebar.removeClass('show');
                }
            });
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\LibraryMS\resources\views/layouts/admin.blade.php ENDPATH**/ ?>