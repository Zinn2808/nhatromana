<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Dashboard</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-0 fw-800">📊 Tổng quan hệ thống</h4>
        <p class="text-muted mb-0" style="font-size:.85rem">Cập nhật: <?php echo e(now()->format('d/m/Y H:i')); ?></p>
    </div>
    <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Đăng tin mới
    </a>
</div>

<!-- Thống kê nhanh -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Tổng bất động sản</div>
                    <div class="stat-value"><?php echo e($stats['total_properties']); ?></div>
                </div>
                <div class="stat-icon">🏠</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Phòng còn trống</div>
                    <div class="stat-value"><?php echo e($stats['available']); ?></div>
                </div>
                <div class="stat-icon">✅</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-orange">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Đang cho thuê</div>
                    <div class="stat-value"><?php echo e($stats['rented']); ?></div>
                </div>
                <div class="stat-icon">🔑</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Doanh thu/tháng</div>
                    <div class="stat-value" style="font-size:1.3rem"><?php echo e(number_format($stats['total_revenue'])); ?>đ</div>
                </div>
                <div class="stat-icon">💰</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Tin nổi bật -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>🌟 Bất động sản nổi bật</span>
                <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php $__empty_1 = true; $__currentLoopData = $featured_properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6">
                        <div class="property-card">
                            <div class="prop-img">
                                <span><?php echo e($p->category_icon ?? '🏠'); ?></span>
                                <span class="prop-badge <?php echo e($p->status == 'available' ? 'badge-available' : 'badge-rented'); ?>">
                                    <?php echo e($p->status == 'available' ? '✅ Còn trống' : '🔑 Đã thuê'); ?>

                                </span>
                            </div>
                            <div class="p-3">
                                <div class="fw-600 mb-1" style="font-size:.875rem"><?php echo e(Str::limit($p->title, 45)); ?></div>
                                <div class="text-muted mb-2" style="font-size:.75rem">
                                    <i class="bi bi-geo-alt"></i> <?php echo e($p->district); ?>, <?php echo e($p->city); ?>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price-tag"><?php echo e(number_format($p->price)); ?>đ/tháng</span>
                                    <a href="<?php echo e(route('properties.show', $p->id)); ?>" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12 text-center py-4 text-muted">Chưa có tin nổi bật</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar stats -->
    <div class="col-lg-4">
        <!-- Thống kê theo loại -->
        <div class="card mb-3">
            <div class="card-header">📂 Phân loại bất động sản</div>
            <div class="card-body p-0">
                <?php $__currentLoopData = $category_stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span style="font-size:.875rem"><?php echo e($cat->icon); ?> <?php echo e($cat->name); ?></span>
                    <span class="badge bg-primary rounded-pill"><?php echo e($cat->count); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Tin đăng mới nhất -->
        <div class="card">
            <div class="card-header">🕒 Tin mới nhất</div>
            <div class="card-body p-0">
                <?php $__currentLoopData = $recent_properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('properties.show', $p->id)); ?>" class="d-block text-decoration-none px-3 py-2 border-bottom hover-bg">
                    <div class="fw-500" style="font-size:.8rem; color:#1e293b"><?php echo e(Str::limit($p->title, 40)); ?></div>
                    <div class="text-muted" style="font-size:.75rem">
                        <?php echo e($p->category_icon); ?> <?php echo e($p->category_name); ?> •
                        <span class="price-tag" style="font-size:.75rem"><?php echo e(number_format($p->price)); ?>đ</span>
                    </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/index.blade.php ENDPATH**/ ?>