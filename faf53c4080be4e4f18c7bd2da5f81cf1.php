


<?php $__env->startSection('content'); ?>
<style>
    .admin-dashboard {
        padding: 40px 6%;
        min-height: 65vh;
    }

    .admin-dashboard h1 {
        color: #702b42;
        margin-bottom: 10px;
    }

    .admin-dashboard p {
        color: #777;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px #00000010;
    }

    .dashboard-card h3 {
        color: #702b42;
    }

    .dashboard-card h2 {
        color: #8b304e;
        font-size: 28px;
    }

    .admin-logout {
        background: #702b42;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 7px;
        cursor: pointer;
    }
</style>

<div class="admin-dashboard">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, <?php echo e(session('admin_name')); ?>!</p>

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Produk</h3>
            <h2><?php echo e($jumlahProduk); ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Pesanan</h3>
            <h2><?php echo e($jumlahPesanan); ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Pelanggan</h3>
            <h2><?php echo e($jumlahPelanggan); ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Penjualan</h3>
            <h2>Rp <?php echo e(number_format($totalPenjualan, 0, ',', '.')); ?></h2>
        </div>
    </div>

    <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="admin-logout">Logout Admin</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>