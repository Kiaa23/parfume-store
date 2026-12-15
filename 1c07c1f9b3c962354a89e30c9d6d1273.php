


<?php $__env->startSection('content'); ?>
<style>
    .detail-pesanan {
        max-width: 850px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .detail-pesanan h1,
    .detail-pesanan h3 {
        color: #702b42;
    }

    .detail-pesanan p {
        color: #666;
        line-height: 1.8;
    }

    .item-pesanan {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .total-pesanan {
        text-align: right;
        color: #702b42 !important;
        font-size: 20px;
        font-weight: bold;
    }

    .btn-kembali {
        display: inline-block;
        background: #702b42;
        color: white;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
    }
</style>

<div class="detail-pesanan">
    <h1>Detail Pesanan</h1>

    <p>Nomor Pesanan: #<?php echo e($pesanan->id_pesanan); ?></p>
    <p>Tanggal: <?php echo e($pesanan->tanggal_pesanan); ?></p>
    <p>Alamat: <?php echo e($pesanan->alamat_pengiriman); ?></p>
    <p>Metode Pembayaran: <?php echo e($pesanan->metode_pembayaran); ?></p>
    <p>Status: <?php echo e($pesanan->status); ?></p>

    <h3>Produk yang Dipesan</h3>

    <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="item-pesanan">
            <strong><?php echo e($item->nama_produk); ?></strong>
            <p>Jumlah: <?php echo e($item->jumlah); ?></p>
            <p>Harga: Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></p>
            <p>Subtotal: Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p class="total-pesanan">
        Total: Rp <?php echo e(number_format($pesanan->total_harga, 0, ',', '.')); ?>

    </p>

    <a href="<?php echo e(route('pesanan.index')); ?>" class="btn-kembali">
        Kembali
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/pesanan/detail.blade.php ENDPATH**/ ?>