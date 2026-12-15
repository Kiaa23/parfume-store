

<?php $__env->startSection('content'); ?>
<style>
    .produk-page {
        padding: 35px 5%;
        background: #fffafb;
        min-height: 80vh;
    }

    .produk-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .produk-heading h1 {
        color: #702b42;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .produk-heading p {
        color: #777;
    }

    .filter-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px #0000000d;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .filter-form input,
    .filter-form select {
        width: 100%;
        padding: 11px;
        border: 1px solid #e5d5da;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .btn-filter {
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 11px;
        cursor: pointer;
    }

    .produk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 25px;
    }

    .produk-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px #00000010;
        transition: .2s;
    }

    .produk-card:hover {
        transform: translateY(-4px);
    }

    .produk-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        background: #f8e9ed;
    }

    .produk-info {
        padding: 16px;
    }

    .produk-info h3 {
        color: #542536;
        margin: 0 0 8px;
    }

    .produk-info p {
        color: #777;
        font-size: 14px;
    }

    .harga {
        color: #8b304e;
        font-weight: bold;
        margin: 12px 0;
    }

    .btn-detail {
        display: block;
        text-align: center;
        text-decoration: none;
        background: #702b42;
        color: white;
        padding: 10px;
        border-radius: 7px;
    }

    .pagination {
        margin-top: 25px;
    }
</style>

<div class="produk-page">

    <div class="produk-heading">
        <h1>Koleksi Parfum Kami</h1>
        <p>Temukan aroma favorit yang sesuai dengan kepribadianmu.</p>
    </div>

    <div class="filter-box">
        <form action="<?php echo e(route('produk.index')); ?>" method="GET" class="filter-form">

            <input type="text" name="search"
                placeholder="Cari nama parfum..."
                value="<?php echo e(request('search')); ?>">

            <select name="brand">
                <option value="">Semua Brand</option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand->id_brand); ?>"
                        <?php echo e(request('brand') == $brand->id_brand ? 'selected' : ''); ?>>
                        <?php echo e($brand->nama_brand); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="kategori">
                <option value="">Semua Kategori</option>
                <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kategori->id_kategori); ?>"
                        <?php echo e(request('kategori') == $kategori->id_kategori ? 'selected' : ''); ?>>
                        <?php echo e($kategori->nama_kategori); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <input type="number" name="min_harga"
                placeholder="Harga minimum"
                value="<?php echo e(request('min_harga')); ?>">

            <input type="number" name="max_harga"
                placeholder="Harga maksimum"
                value="<?php echo e(request('max_harga')); ?>">

            <button type="submit" class="btn-filter">Cari Produk</button>
        </form>
    </div>

    <div class="produk-grid">
        <?php $__empty_1 = true; $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="produk-card">

                <?php if($produk->gambar): ?>
                    <img src="<?php echo e(asset('storage/produk/' . $produk->gambar)); ?>"
                        alt="<?php echo e($produk->nama_produk); ?>">
                <?php else: ?>
                    <img src="https://placehold.co/400x300?text=Parfum"
                        alt="Gambar parfum">
                <?php endif; ?>

                <div class="produk-info">
                    <h3><?php echo e($produk->nama_produk); ?></h3>

                    <p><?php echo e($produk->brand->nama_brand ?? 'Brand tidak tersedia'); ?></p>

                    <div class="harga">
                        Rp <?php echo e(number_format($produk->harga, 0, ',', '.')); ?>

                    </div>

                    <a href="<?php echo e(route('produk.detail', $produk->id_produk)); ?>"
                        class="btn-detail">
                        Lihat Detail
                    </a>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Produk yang kamu cari belum tersedia.</p>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php echo e($produks->links()); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/produk/index.blade.php ENDPATH**/ ?>