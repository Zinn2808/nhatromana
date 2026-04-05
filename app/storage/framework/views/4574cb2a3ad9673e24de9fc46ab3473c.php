<?php $__env->startSection('title', 'Đăng tin bất động sản'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('properties.index')); ?>">Bất động sản</a></li>
    <li class="breadcrumb-item active">Đăng tin mới</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-xl-9">
<h5 class="mb-4 fw-700">📝 Đăng tin Bất động sản / Nhà trọ mới</h5>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <i class="bi bi-exclamation-circle me-2"></i>
    <strong>Vui lòng kiểm tra lại:</strong>
    <ul class="mb-0 mt-1">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('properties.store')); ?>">
<?php echo csrf_field(); ?>
<div class="card mb-3">
    <div class="card-header">🏠 Thông tin cơ bản</div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Tiêu đề tin đăng <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                placeholder="Ví dụ: Phòng trọ sạch đẹp, gần ĐH, giá rẻ quận 3"
                value="<?php echo e(old('title')); ?>" required>
            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Loại bất động sản <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">Chọn loại...</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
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
                    <option value="<?php echo e($loc->id); ?>" <?php echo e(old('location_id') == $loc->id ? 'selected' : ''); ?>>
                        <?php echo e($loc->district); ?>, <?php echo e($loc->city); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Địa chỉ cụ thể <span class="text-danger">*</span></label>
            <input type="text" name="address" class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                placeholder="Số nhà, đường, phường/xã, quận/huyện..."
                value="<?php echo e(old('address')); ?>" required>
            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="mt-3">
            <label class="form-label">Mô tả chi tiết</label>
            <textarea name="description" class="form-control" rows="4"
                placeholder="Mô tả về phòng/nhà: nội thất, ưu điểm, môi trường xung quanh..."><?php echo e(old('description')); ?></textarea>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">📐 Chi tiết phòng / nhà</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Giá thuê (VNĐ/tháng) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    placeholder="3500000" value="<?php echo e(old('price')); ?>" required min="100000">
                <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Diện tích (m²)</label>
                <input type="number" name="area" class="form-control" placeholder="20" value="<?php echo e(old('area')); ?>" step="0.5">
            </div>
            <div class="col-md-3">
                <label class="form-label">Số phòng ngủ</label>
                <select name="bedrooms" class="form-select">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                    <option value="<?php echo e($i); ?>" <?php echo e(old('bedrooms') == $i ? 'selected' : ''); ?>><?php echo e($i); ?> PN</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Số người tối đa</label>
                <input type="number" name="max_tenants" class="form-control" placeholder="2" value="<?php echo e(old('max_tenants', 2)); ?>" min="1">
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label">Trạng thái</label>
            <div class="d-flex gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="available"
                        <?php echo e(old('status', 'available') == 'available' ? 'checked' : ''); ?> id="s1">
                    <label class="form-check-label" for="s1">✅ Còn trống</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="rented"
                        <?php echo e(old('status') == 'rented' ? 'checked' : ''); ?> id="s2">
                    <label class="form-check-label" for="s2">🔑 Đã thuê</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="maintenance"
                        <?php echo e(old('status') == 'maintenance' ? 'checked' : ''); ?> id="s3">
                    <label class="form-check-label" for="s3">🔧 Bảo trì</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">✨ Tiện nghi & Dịch vụ</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_wifi" id="wifi" <?php echo e(old('has_wifi') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="wifi">📶 Wifi miễn phí</label>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_parking" id="parking" <?php echo e(old('has_parking') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="parking">🅿️ Chỗ đỗ xe</label>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_ac" id="ac" <?php echo e(old('has_ac') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="ac">❄️ Điều hòa</label>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_washing" id="washing" <?php echo e(old('has_washing') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="washing">🌀 Máy giặt</label>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_kitchen" id="kitchen" <?php echo e(old('has_kitchen') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="kitchen">🍳 Nhà bếp</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">👤 Thông tin liên hệ chủ nhà</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Họ tên chủ nhà <span class="text-danger">*</span></label>
                <input type="text" name="owner_name" class="form-control" placeholder="Nguyễn Văn A" value="<?php echo e(old('owner_name')); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                <input type="text" name="owner_phone" class="form-control" placeholder="0901234567" value="<?php echo e(old('owner_phone')); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="owner_email" class="form-control" placeholder="owner@email.com" value="<?php echo e(old('owner_email')); ?>">
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-x-lg"></i> Hủy
    </a>
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg"></i> Đăng tin ngay
    </button>
</div>
</form>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/properties/create.blade.php ENDPATH**/ ?>