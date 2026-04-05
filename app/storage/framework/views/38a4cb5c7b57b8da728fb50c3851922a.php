<?php $__env->startSection('title', 'Danh sách Bất động sản'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">Bất động sản</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-700">🏠 Danh sách Bất động sản / Nhà trọ</h5>
        <small class="text-muted">Tổng: <?php echo e($stats['total']); ?> | Còn trống: <?php echo e($stats['available']); ?> | Đã thuê: <?php echo e($stats['rented']); ?></small>
    </div>
    <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Đăng tin
    </a>
</div>

<!-- Bộ lọc tìm kiếm -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('properties.index')); ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <div class="search-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text" name="keyword" class="form-control"
                            placeholder="Tìm kiếm theo tên, địa chỉ..."
                            value="<?php echo e(request('keyword')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Tất cả loại</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->icon); ?> <?php echo e($cat->name); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="available" <?php echo e(request('status') == 'available' ? 'selected' : ''); ?>>✅ Còn trống</option>
                        <option value="rented" <?php echo e(request('status') == 'rented' ? 'selected' : ''); ?>>🔑 Đã thuê</option>
                        <option value="maintenance" <?php echo e(request('status') == 'maintenance' ? 'selected' : ''); ?>>🔧 Bảo trì</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control"
                        placeholder="Giá tối đa (đ)" value="<?php echo e(request('max_price')); ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> Lọc
                    </button>
                    <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Grid bất động sản -->
<?php if($properties->count() > 0): ?>
<div class="row g-3">
    <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6 col-xl-4">
        <div class="property-card h-100">
            <div class="prop-img">
                <span style="font-size:3.5rem"><?php echo e($p->category_icon ?? '🏠'); ?></span>
                <?php if($p->is_featured): ?>
                <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark" style="font-size:.65rem">
                    ⭐ Nổi bật
                </span>
                <?php endif; ?>
                <span class="prop-badge <?php echo e($p->status == 'available' ? 'badge-available' : ($p->status == 'rented' ? 'badge-rented' : 'badge-maintenance')); ?>">
                    <?php if($p->status == 'available'): ?> ✅ Còn trống
                    <?php elseif($p->status == 'rented'): ?> 🔑 Đã thuê
                    <?php else: ?> 🔧 Bảo trì <?php endif; ?>
                </span>
            </div>
            <div class="p-3">
                <div class="fw-600 mb-1" style="font-size:.9rem; line-height:1.4"><?php echo e($p->title); ?></div>
                <div class="text-muted mb-2" style="font-size:.78rem">
                    <i class="bi bi-geo-alt"></i>
                    <?php echo e(Str::limit($p->address, 50)); ?>

                    <?php if($p->district): ?> • <?php echo e($p->district); ?> <?php endif; ?>
                </div>

                <!-- Thông tin nhanh -->
                <div class="d-flex gap-2 mb-2 flex-wrap">
                    <?php if($p->area): ?><span class="amenity-tag">📐 <?php echo e($p->area); ?>m²</span><?php endif; ?>
                    <?php if($p->bedrooms): ?><span class="amenity-tag">🛏 <?php echo e($p->bedrooms); ?> PN</span><?php endif; ?>
                    <?php if($p->max_tenants): ?><span class="amenity-tag">👤 <?php echo e($p->max_tenants); ?> người</span><?php endif; ?>
                </div>

                <!-- Tiện ích -->
                <div class="d-flex gap-1 mb-3 flex-wrap">
                    <?php if($p->has_wifi): ?><span class="amenity-tag">📶 Wifi</span><?php endif; ?>
                    <?php if($p->has_parking): ?><span class="amenity-tag">🅿️ Đỗ xe</span><?php endif; ?>
                    <?php if($p->has_ac): ?><span class="amenity-tag">❄️ Điều hòa</span><?php endif; ?>
                    <?php if($p->has_kitchen): ?><span class="amenity-tag">🍳 Bếp</span><?php endif; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <div>
                        <div class="price-tag"><?php echo e(number_format($p->price)); ?>đ</div>
                        <div class="text-muted" style="font-size:.7rem">/tháng</div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="<?php echo e(route('properties.show', $p->id)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?php echo e(route('properties.edit', $p->id)); ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="<?php echo e(route('properties.destroy', $p->id)); ?>" class="d-inline"
                            onsubmit="return confirm('Xác nhận xóa?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="mt-4 d-flex justify-content-center">
    <?php echo e($properties->withQueryString()->links()); ?>

</div>

<?php else: ?>
<div class="card">
    <div class="card-body text-center py-5">
        <div style="font-size:4rem">🔍</div>
        <h5 class="mt-3">Không tìm thấy bất động sản nào</h5>
        <p class="text-muted">Thử thay đổi bộ lọc hoặc đăng tin mới</p>
        <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Đăng tin ngay
        </a>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/properties/index.blade.php ENDPATH**/ ?>