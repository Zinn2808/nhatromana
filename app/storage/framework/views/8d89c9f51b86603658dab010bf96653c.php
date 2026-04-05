<?php $__env->startSection('title', 'Khách thuê'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Khách thuê</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-700">👥 Quản lý Khách thuê</h5>
    <a href="<?php echo e(route('tenants.create')); ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Thêm khách thuê
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="search-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text" name="keyword" class="form-control"
                            placeholder="Tìm theo tên, SĐT, CCCD..." value="<?php echo e(request('keyword')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                    <a href="<?php echo e(route('tenants.index')); ?>" class="btn btn-outline-secondary ms-1">X</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Họ tên</th>
                        <th>CCCD/CMND</th>
                        <th>Điện thoại</th>
                        <th>Email</th>
                        <th>Nghề nghiệp</th>
                        <th>Ngày đăng ký</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($t->id); ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-700"
                                    style="width:34px;height:34px;font-size:.85rem">
                                    <?php echo e(mb_substr($t->full_name, 0, 1)); ?>

                                </div>
                                <div>
                                    <div class="fw-600"><?php echo e($t->full_name); ?></div>
                                    <?php if($t->gender): ?>
                                    <small class="text-muted"><?php echo e($t->gender == 'male' ? '♂ Nam' : '♀ Nữ'); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><code><?php echo e($t->id_card); ?></code></td>
                        <td><a href="tel:<?php echo e($t->phone); ?>"><?php echo e($t->phone); ?></a></td>
                        <td><?php echo e($t->email ?? '—'); ?></td>
                        <td><?php echo e($t->occupation ?? '—'); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($t->created_at)->format('d/m/Y')); ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('tenants.show', $t->id)); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('tenants.edit', $t->id)); ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('tenants.destroy', $t->id)); ?>"
                                    onsubmit="return confirm('Xóa khách thuê này?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">Chưa có khách thuê nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3"><?php echo e($tenants->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/tenants/index.blade.php ENDPATH**/ ?>