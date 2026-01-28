<?php $__env->startSection('title', 'Borrow Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Borrow Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newBorrowModal">
        <i class="bi bi-plus-lg me-2"></i>New Borrow
    </button>
</div>

<div class="card">
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-3">
                <form method="GET" action="<?php echo e(route('admin.borrows')); ?>">
                    <select class="form-select" name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="borrowed" <?php echo e(request('status') == 'borrowed' ? 'selected' : ''); ?>>Borrowed</option>
                        <option value="returned" <?php echo e(request('status') == 'returned' ? 'selected' : ''); ?>>Returned</option>
                        <option value="overdue" <?php echo e(request('status') == 'overdue' ? 'selected' : ''); ?>>Overdue</option>
                        <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Approved</option>
                        <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                </form>
            </div>
            <div class="col-md-3">
                <form method="GET" action="<?php echo e(route('admin.borrows')); ?>">
                    <input type="date" class="form-control" name="date" value="<?php echo e(request('date')); ?>" onchange="this.form.submit()">
                </form>
            </div>
            <div class="col-md-6">
                <form method="GET" action="<?php echo e(route('admin.borrows')); ?>">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search by book or user..." value="<?php echo e(request('search')); ?>" oninput="this.form.submit()">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Borrow ID</th>
                        <th>Book Title</th>
                        <th>User</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Reason</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                        <th>Generate Report</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $borrowRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>#<?php echo e($request->id); ?></td>
                            <td><?php echo e($request->book->title); ?></td>
                            <td><?php echo e($request->user->name); ?></td>
                            <td><?php echo e($request->pickup_date); ?></td>
                            <td><?php echo e($request->return_date); ?></td>
                            
                            <td><?php echo e($request->reason); ?></td>
                            <td><?php echo e($request->location); ?></td>
                            <td>
                                <!-- Status Badge with custom color based on status -->
                                <span class="badge
                                    <?php if($request->status == 'pending'): ?> bg-warning text-dark <?php endif; ?>
                                    <?php if($request->status == 'approved'): ?> bg-success text-white <?php endif; ?>
                                    <?php if($request->status == 'borrowed'): ?> bg-primary text-white <?php endif; ?>
                                    <?php if($request->status == 'returned'): ?> bg-secondary text-white <?php endif; ?>
                                    <?php if($request->status == 'rejected'): ?> bg-danger text-white <?php endif; ?>
                                    <?php if($request->status == 'overdue'): ?> bg-danger text-white <?php endif; ?>">
                                    <?php echo e(ucfirst($request->status)); ?>

                                </span>
                            </td>
                            <td>
                                <!-- Approve Button -->
                                <?php if($request->status == 'pending'): ?>
                                    <form action="<?php echo e(route('admin.borrows.update', ['id' => $request->id, 'status' => 'approved'])); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <button type="submit" class="btn btn-sm btn-success me-1">Approve</button>
                                    </form>
                                    <form action="<?php echo e(route('admin.borrows.update', ['id' => $request->id, 'status' => 'rejected'])); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                <?php elseif($request->status == 'approved'): ?>
                                    <!-- Borrowed Button -->
                                    <form action="<?php echo e(route('admin.borrows.update', ['id' => $request->id, 'status' => 'borrowed'])); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <button type="submit" class="btn btn-sm btn-primary">Mark as Borrowed</button>
                                    </form>
                                <?php elseif($request->status == 'borrowed'): ?>
                                    <!-- Return Button -->
                                    <form action="<?php echo e(route('admin.borrows.return', ['id' => $request->id])); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <button type="submit" class="btn btn-sm btn-warning">Return Book</button>
                                    </form>
                                <?php elseif($request->status == 'returned'): ?>
                                    <!-- Re-approve Button (Optional: to approve again after return) -->
                                    <form action="<?php echo e(route('admin.borrows.update', ['id' => $request->id, 'status' => 'approved'])); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <button type="submit" class="btn btn-sm btn-success">Re-Approve</button>
                                    </form>
                                <?php endif; ?>

                                <!-- View Overdue Details Button -->
                                <?php if($request->status == 'overdue'): ?>
                                    <a href="<?php echo e(route('admin.borrow.overdueDetail', ['id' => $request->id])); ?>" class="btn btn-sm btn-info">
                                        View Overdue Details
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Generate Report Button -->
                                <a href="<?php echo e(route('admin.generateReport', ['id' => $request->id])); ?>" class="btn btn-sm btn-secondary">Generate Report</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php if($borrowRequests->onFirstPage()): ?> disabled <?php endif; ?>">
                    <a class="page-link" href="<?php echo e($borrowRequests->previousPageUrl()); ?>" tabindex="-1">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#"><?php echo e($borrowRequests->currentPage()); ?></a></li>
                <li class="page-item <?php if($borrowRequests->hasMorePages()): ?> "" <?php endif; ?>">
                    <a class="page-link" href="<?php echo e($borrowRequests->nextPageUrl()); ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<!-- New Borrow Modal -->
<div class="modal fade" id="newBorrowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Borrow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo e(route('admin.borrows.create')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Select Book</label>
                        <select class="form-select" name="book_id" required>
                            <option value="">Choose a book...</option>
                            <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($book->id); ?>"><?php echo e($book->title); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select User</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Choose a user...</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Borrow Date</label>
                        <input type="date" class="form-control" name="pickup_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="return_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason for Borrowing</label>
                        <textarea class="form-control" name="reason" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <select class="form-select" name="location" required>
                            <option value="Jasin Library">Jasin Library</option>
                            <option value="Melaka Library">Melaka Library</option>
                            <option value="KL Central Library">KL Central Library</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="form-control" name="contact" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Borrow</button>
                </form>
                
            </div>
        </div>
    </div>
</div>

<!-- Cancel Borrow Modal -->
<div class="modal fade" id="cancelBorrowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Borrow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this borrow? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep it</button>
                <button type="button" class="btn btn-danger">Yes, Cancel Borrow</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Handle cancel modal
    const cancelModal = document.getElementById('cancelBorrowModal');
    cancelModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const borrowId = button.getAttribute('data-borrow-id');
        // You can use borrowId to handle the cancellation
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\LibraryMS\resources\views/admin/borrowmanagement/borrowlist.blade.php ENDPATH**/ ?>