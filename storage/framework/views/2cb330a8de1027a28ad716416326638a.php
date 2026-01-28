<?php $__env->startSection('title', 'Library Homepage'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section with Search -->
    <div class="hero-section text-center py-5">
        <div class="hero-content">
            <h1>Read Your Favourite Books</h1>
            <div class="search-container mt-4">
                <input type="text" class="form-control w-75 mx-auto" placeholder="Search book titles, authors, publishers...">
            </div>
        </div>
    </div>

    <!-- Featured Book Section (Carousel for Newest Books) -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Newly Added Books</h2>
        <div id="featuredBookCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <?php $__currentLoopData = $newestBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" data-bs-target="#featuredBookCarousel" data-bs-slide-to="<?php echo e($index); ?>" class="<?php if($index == 0): ?> active <?php endif; ?>" aria-current="<?php if($index == 0): ?> true <?php endif; ?>" aria-label="Slide <?php echo e($index + 1); ?>"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="carousel-inner">
                <?php $__currentLoopData = $newestBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php if($index == 0): ?> active <?php endif; ?>">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <!-- Book Info Section -->
                            <div class="book-info text-center text-md-left mb-3 mb-md-0 col-lg-6">
                                <h3><?php echo e($book->title); ?></h3>
                                <p><strong>Genre:</strong> <?php echo e($book->genre); ?></p>
                                <p><strong>Author:</strong> <?php echo e($book->author); ?></p>
                                <p><strong>Description:</strong> <?php echo e(Str::limit($book->synopsis, 150)); ?></p>
                                <p><strong>Status:</strong> <?php echo e(ucfirst($book->status)); ?></p>
                                <p><strong>Quantity:</strong> <?php echo e($book->quantity); ?></p>
                                <div class="buttons mt-3">
                                    <!-- Borrow Now Button with animation -->
                                    <a href="<?php echo e(route('book.detail', $book->id)); ?>" class="btn btn-primary animated-button">Borrow Now</a>
                                </div>
                            </div>
                            <!-- Book Image Section -->
                            <div class="book-image mt-4 mt-md-0 col-lg-6">
                                <img src="<?php echo e(asset('images/books/' . $book->image)); ?>" alt="<?php echo e($book->title); ?>" class="img-fluid rounded shadow" style="max-height: 250px; object-fit: contain;">
                            </div>
                        </div>
                        <!-- Carousel Caption -->
                        <div class="carousel-caption d-none d-md-block">
                            <h5><?php echo e($book->title); ?></h5>
                            <p><?php echo e(Str::limit($book->synopsis, 100)); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#featuredBookCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuredBookCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <!-- Best Books Section -->
    <div class="best-books mt-5">
        <h2 class="text-center mb-4">Best Authors' Books</h2>
        <div class="container">
            <div class="row justify-content-center">
                <?php $__currentLoopData = $bestBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <!-- Wrap the entire card in a link -->
                        <a href="<?php echo e(route('book.detail', $book->id)); ?>" class="book-card text-center">
                            <div class="book-image-container">
                                <img src="<?php echo e(asset('images/books/' . $book->image)); ?>" alt="<?php echo e($book->title); ?>" class="img-fluid rounded shadow book-image" style="max-height: 300px; object-fit: contain;">
                            </div>
                            <p class="mt-2"><?php echo e($book->title); ?></p>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.user', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\LibraryMS\resources\views/static/userhome.blade.php ENDPATH**/ ?>