<?php $__env->startSection('title', 'Chi tiết hợp đồng #' . $contract->id); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('contracts.index')); ?>">Hợp đồng</a></li>
    <li class="breadcrumb-item active">HĐ #<?php echo e($contract->id); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-700 mb-0">📄 Hợp đồng thuê #<?php echo e($contract->id); ?></h5>
    <div class="d-flex gap-2">
        <?php if($contract->status == 'active'): ?>
            <span class="badge badge-available px-3 py-2" style="font-size:.85rem">✅ Đang hiệu lực</span>
        <?php else: ?>
            <span class="badge bg-secondary px-3 py-2" style="font-size:.85rem">⏰ Hết hạn</span>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">🏠 Thông tin bất động sản</div>
            <div class="card-body">
                <h6 class="fw-700"><?php echo e($contract->property_title); ?></h6>
                <div class="mb-2 text-muted"><i class="bi bi-geo-alt"></i> <?php echo e($contract->property_address); ?></div>
                <div class="mb-1"><strong>Giá niêm yết:</strong> <span class="text-primary fw-600"><?php echo e(number_format($contract->property_price)); ?>đ/tháng</span></div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">👤 Thông tin khách thuê</div>
            <div class="card-body">
                <h6 class="fw-700"><?php echo e($contract->tenant_name); ?></h6>
                <div class="mb-1"><strong>CCCD:</strong> <code><?php echo e($contract->tenant_id_card); ?></code></div>
                <div class="mb-1"><strong>SĐT:</strong> <a href="tel:<?php echo e($contract->tenant_phone); ?>"><?php echo e($contract->tenant_phone); ?></a></div>
                <div class="mb-1"><strong>Email:</strong> <?php echo e($contract->tenant_email ?? '—'); ?></div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">💰 Chi tiết tài chính & Thời hạn</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6 col-md-3 text-center">
                        <div style="font-size:1.5rem">📅</div>
                        <div class="fw-700"><?php echo e(\Carbon\Carbon::parse($contract->start_date)->format('d/m/Y')); ?></div>
                        <div class="text-muted" style="font-size:.75rem">Ngày bắt đầu</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div style="font-size:1.5rem">🏁</div>
                        <div class="fw-700"><?php echo e(\Carbon\Carbon::parse($contract->end_date)->format('d/m/Y')); ?></div>
                        <div class="text-muted" style="font-size:.75rem">Ngày kết thúc</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div style="font-size:1.5rem">💵</div>
                        <div class="fw-700 text-primary"><?php echo e(number_format($contract->monthly_rent)); ?>đ</div>
                        <div class="text-muted" style="font-size:.75rem">Tiền thuê/tháng</div>
                    </div>
                    <div class="col-6 col-md-3 text-center">
                        <div style="font-size:1.5rem">🔐</div>
                        <div class="fw-700 text-success"><?php echo e(number_format($contract->deposit)); ?>đ</div>
                        <div class="text-muted" style="font-size:.75rem">Tiền đặt cọc</div>
                    </div>
                </div>
                <?php if($contract->notes): ?>
                <div class="mt-3 pt-3 border-top">
                    <strong>📝 Ghi chú:</strong>
                    <p class="text-muted mb-0 mt-1"><?php echo e($contract->notes); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="<?php echo e(route('contracts.index')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/contracts/show.blade.php ENDPATH**/ ?>