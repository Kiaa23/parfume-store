


<?php $__env->startSection('content'); ?>
<style>
    .pesanan-page {
        max-width: 950px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .pesanan-page h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 30px;
    }

    .pesanan-item {
        padding: 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .pesanan-item h3 {
        color: #702b42;
    }

    .pesanan-item p {
        color: #666;
    }

    .status {
        color: #8b304e;
        font-weight: bold;
    }

    .btn-detail {
        background: #702b42;
        color: white;
        padding: 10px 15px;
        border-radius: 7px;
        text-decoration: none;
    }
</style>

<div class="pesanan-page">
    <h1>Riwayat Pesanan</h1>

    <?php $__empty_1 = true; $__currentLoopData = $pesanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="pesanan-item">
            <div>
                <h3>Pesanan #<?php echo e($pesanan->id_pesanan); ?></h3>
                <p><?php echo e($pesanan->tanggal_pesanan); ?></p>
                <p>
                    Total: Rp <?php echo e(number_format($pesanan->total_harga, 0, ',', '.')); ?>

                </p>
                <p class="status">Status: <?php echo e($pesanan->status); ?></p>
            </div>

            <a href="<?php echo e(route('pesanan.detail', $pesanan->id_pesanan)); ?>"
                class="btn-detail">
                Lihat Detail
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="text-align:center;color:#777;">
            Belum ada riwayat pesanan.
        </p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/pesanan/index.blade.php ENDPATH**/ ?>