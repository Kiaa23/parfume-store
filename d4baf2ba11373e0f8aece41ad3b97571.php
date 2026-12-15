<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Brand - Perfume Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #222;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .success {
            background: #d4edda;
            padding: 12px;
            margin: 15px 0;
            color: #155724;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Brand Parfum</h2>

    <?php if(session('success')): ?>
        <div class="success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('brands.create')); ?>" class="btn">
        + Tambah Brand
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Brand</th>
                <th>Logo</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($brand->nama_brand); ?></td>
                    <td>
                        <?php if($brand->logo): ?>
                            <img src="<?php echo e(asset('storage/'.$brand->logo)); ?>"
                                 width="60" alt="Logo Brand">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($brand->deskripsi ?? '-'); ?></td>
                    <td>
                        <a href="<?php echo e(route('brands.edit', $brand->id_brand)); ?>">
                            Edit
                        </a>

                        <form action="<?php echo e(route('brands.destroy', $brand->id_brand)); ?>"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus brand ini?')"
                              style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">Belum ada data brand.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/brands/index.blade.php ENDPATH**/ ?>