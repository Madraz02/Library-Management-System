<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<!-- Main Content -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Welcome, Admin!</h1>
        <p class="text-muted"><?php echo e(date('F d, Y | h:i A')); ?></p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-5">
    <!-- Returned Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h5 class="card-title">Returned Books</h5>
                <h2 class="mb-0"><?php echo e($returnedBooks ?? 0); ?></h2>
            </div>
        </div>
    </div>

    <!-- Borrowed Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Borrowed Books</h5>
                <h2 class="mb-0"><?php echo e($borrowedBooks ?? 0); ?></h2>
            </div>
        </div>
    </div>

    <!-- Overdue Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Overdue Books</h5>
                <h2 class="mb-0"><?php echo e($overdueBooks ?? 0); ?></h2>
            </div>
        </div>
    </div>

    <!-- New Members Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">New Members</h5>
                <h2 class="mb-0"><?php echo e($newMembers ?? 0); ?></h2>
            </div>
        </div>
    </div>

    <!-- Total Visitors Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Visitors</h5>
                <h2 class="mb-0"><?php echo e($totalVisitors ?? 0); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- User List -->
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Users</h5>
        <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($userList)): ?>
                        <?php $__currentLoopData = $userList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($user['user_id']); ?></td>
                            <td><?php echo e($user['username']); ?></td>
                            <td><?php echo e($user['email']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Book List -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Books</h5>
        <a href="<?php echo e(route('admin.books')); ?>" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>ISBN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($bookList)): ?>
                        <?php $__currentLoopData = $bookList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($book['book_id']); ?></td>
                            <td><?php echo e($book['title']); ?></td>
                            <td><?php echo e($book['author']); ?></td>
                            <td><?php echo e($book['genre']); ?></td>
                            <td><?php echo e($book['isbn']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\LibraryMS\resources\views/admin/admindashboard.blade.php ENDPATH**/ ?>