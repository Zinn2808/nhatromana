<?php $__env->startSection('title', 'Hợp đồng thuê'); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Hợp đồng</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-700">📄 Quản lý Hợp đồng thuê</h5>
    <a href="<?php echo e(route('contracts.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tạo hợp đồng
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bất động sản</th>
                    <th>Khách thuê</th>
                    <th>Thời hạn</th>
                    <th>Tiền thuê/tháng</th>
                    <th>Đặt cọc</th>
                    <th>Trạng thái</th>
                    <th>Xem</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($c->id); ?></td>
                    <td>
                        <div class="fw-600" style="font-size:.85rem"><?php echo e(Str::limit($c->property_title, 35)); ?></div>
                        <div class="text-muted" style="font-size:.75rem"><i class="bi bi-geo-alt"></i> <?php echo e(Str::limit($c->property_address, 30)); ?></div>
                    </td>
                    <td>
                        <div class="fw-500"><?php echo e($c->tenant_name); ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?php echo e($c->tenant_phone); ?></div>
                    </td>
                    <td style="font-size:.8rem">
                        <div><?php echo e(\Carbon\Carbon::parse($c->start_date)->format('d/m/Y')); ?></div>
                        <div class="text-muted">→ <?php echo e(\Carbon\Carbon::parse($c->end_date)->format('d/m/Y')); ?></div>
                    </td>
                    <td class="fw-700 text-primary"><?php echo e(number_format($c->monthly_rent)); ?>đ</td>
                    <td><?php echo e(number_format($c->deposit)); ?>đ</td>
                    <td>
                        <?php if($c->status == 'active'): ?>
                            <span class="badge badge-available">✅ Hiệu lực</span>
                        <?php elseif($c->status == 'expired'): ?>
                            <span class="badge bg-secondary">⏰ Hết hạn</span>
                        <?php else: ?>
                            <span class="badge badge-rented">❌ Chấm dứt</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('contracts.show', $c->id)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Chưa có hợp đồng nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?php echo e($contracts->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/contracts/index.blade.php ENDPATH**/ ?>