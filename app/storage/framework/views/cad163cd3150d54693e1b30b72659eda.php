<?php $__env->startSection('title', 'Chỉnh sửa bất động sản'); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('properties.index')); ?>">Bất động sản</a></li>
    <li class="breadcrumb-item active">Chỉnh sửa</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-xl-9">
<h5 class="mb-4 fw-700">✏️ Chỉnh sửa tin đăng</h5>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div>• <?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('properties.update', $property->id)); ?>">
<?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="card mb-3">
    <div class="card-header">🏠 Thông tin cơ bản</div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="<?php echo e($property->title); ?>" required>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Loại bất động sản</label>
                <select name="category_id" class="form-select">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e($property->category_id == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->icon); ?> <?php echo e($cat->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Khu vực</label>
                <select name="location_id" class="form-select">
                    <option value="">Chọn khu vực...</option>
                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($loc->id); ?>" <?php echo e($property->location_id == $loc->id ? 'selected' : ''); ?>>
                        <?php echo e($loc->district); ?>, <?php echo e($loc->city); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
            <input type="text" name="address" class="form-control" value="<?php echo e($property->address); ?>" required>
        </div>
        <div class="mt-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?php echo e($property->description); ?></textarea>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">📐 Chi tiết</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Giá thuê (đ/tháng)</label>
                <input type="number" name="price" class="form-control" value="<?php echo e($property->price); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Diện tích (m²)</label>
                <input type="number" name="area" class="form-control" value="<?php echo e($property->area); ?>" step="0.5">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phòng ngủ</label>
                <input type="number" name="bedrooms" class="form-control" value="<?php echo e($property->bedrooms); ?>" min="1">
            </div>
            <div class="col-md-3">
                <label class="form-label">Số người tối đa</label>
                <input type="number" name="max_tenants" class="form-control" value="<?php echo e($property->max_tenants); ?>" min="1">
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Trạng thái</label>
            <div class="d-flex gap-3">
                <?php $__currentLoopData = ['available' => '✅ Còn trống', 'rented' => '🔑 Đã thuê', 'maintenance' => '🔧 Bảo trì']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="<?php echo e($val); ?>"
                        <?php echo e($property->status == $val ? 'checked' : ''); ?>>
                    <label class="form-check-label"><?php echo e($label); ?></label>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">✨ Tiện nghi</div>
    <div class="card-body">
        <div class="row g-3">
            <?php $__currentLoopData = ['has_wifi' => '📶 Wifi', 'has_parking' => '🅿️ Đỗ xe', 'has_ac' => '❄️ Điều hòa', 'has_washing' => '🌀 Máy giặt', 'has_kitchen' => '🍳 Bếp']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="<?php echo e($field); ?>" <?php echo e($property->$field ? 'checked' : ''); ?>>
                    <label class="form-check-label"><?php echo e($label); ?></label>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">👤 Thông tin chủ nhà</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Họ tên</label>
                <input type="text" name="owner_name" class="form-control" value="<?php echo e($property->owner_name); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Điện thoại</label>
                <input type="text" name="owner_phone" class="form-control" value="<?php echo e($property->owner_phone); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="owner_email" class="form-control" value="<?php echo e($property->owner_email); ?>">
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="<?php echo e(route('properties.show', $property->id)); ?>" class="btn btn-outline-secondary">Hủy</a>
    <button type="submit" class="btn btn-primary px-4">💾 Lưu thay đổi</button>
</div>
</form>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/properties/edit.blade.php ENDPATH**/ ?>