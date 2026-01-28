<?php $__env->startSection('title', 'Overdue Book Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body">
        <h3>Overdue Book Details</h3>

        <p><strong>Book Title:</strong> <?php echo e($borrowRequest->book->title); ?></p>
        <p><strong>User Name:</strong> <?php echo e($borrowRequest->user->name); ?></p>
        <p><strong>Borrow Date:</strong> <?php echo e($borrowRequest->pickup_date); ?></p>
        <p><strong>Due Date:</strong> <?php echo e($borrowRequest->return_date); ?></p>
        <p><strong>Status:</strong> <?php echo e(ucfirst($borrowRequest->status)); ?></p>

        <?php if($overdueCharge > 0): ?>
            <p><strong>Overdue Charge:</strong> $<?php echo e($overdueCharge); ?> (<?php echo e($overdueCharge / 5); ?> days overdue)</p>
        <?php else: ?>
            <p><strong>No overdue charge (on time or already returned).</strong></p>
        <?php endif; ?>

        <a href="<?php echo e(route('admin.borrows')); ?>" class="btn btn-primary">Back to Borrow Requests</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\LibraryMS\resources\views/admin/borrowmanagement/overdueDetail.blade.php ENDPATH**/ ?>