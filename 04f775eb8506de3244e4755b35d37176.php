


<?php $__env->startSection('content'); ?>
<style>
    .admin-produk {
        padding: 40px 5%;
    }

    .admin-produk h1 {
        color: #702b42;
        margin-bottom: 20px;
    }

    .btn-tambah {
        display: inline-block;
        background: #702b42;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .tabel-produk {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .tabel-produk th,
    .tabel-produk td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .tabel-produk th {
        background: #702b42;
        color: white;
    }

    .tabel-produk img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 7px;
    }

    .btn-edit, .btn-hapus {
        padding: 7px 11px;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-edit {
        background: #b47720;
    }

    .btn-hapus {
        background: #b33b55;
    }
</style>

<div class="admin-produk">
    <h1>Kelola Produk</h1>

    <?php if(session('success')): ?>
        <p style="color:green"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.produk.create')); ?>" class="btn-tambah">
        + Tambah Produk
    </a>

    <table class="tabel-produk">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Brand</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td>
                        <?php if($produk->gambar): ?>
                            <img src="<?php echo e(asset('storage/produk/' . $produk->gambar)); ?>">
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($produk->nama_produk); ?></td>
                    <td><?php echo e($produk->brand->nama_brand ?? '-'); ?></td>
                    <td><?php echo e($produk->kategori->nama_kategori ?? '-'); ?></td>
                    <td>Rp <?php echo e(number_format($produk->harga, 0, ',', '.')); ?></td>
                    <td><?php echo e($produk->stok); ?></td>
                    <td>
                        <a href="<?php echo e(route('admin.produk.edit', $produk->id_produk)); ?>"
                           class="btn-edit">Edit</a>

                        <form action="<?php echo e(route('admin.produk.destroy', $produk->id_produk)); ?>"
                              method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-hapus"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada produk.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/admin/produk/index.blade.php ENDPATH**/ ?>