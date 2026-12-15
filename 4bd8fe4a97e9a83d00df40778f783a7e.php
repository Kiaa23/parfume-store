

<?php $__env->startSection('content'); ?>
<style>
    .cart-page {
        padding: 40px 7%;
        background: #fffafb;
        min-height: 65vh;
    }

    .cart-page h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 30px;
    }

    .cart-box {
        max-width: 950px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 18px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item img {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
    }

    .cart-info {
        flex: 1;
    }

    .cart-info h3 {
        color: #702b42;
        margin-top: 0;
    }

    .cart-info p {
        color: #777;
    }

    .cart-info input {
        width: 65px;
        padding: 7px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .btn-cart {
        padding: 8px 13px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        color: white;
        background: #702b42;
    }

    .btn-delete {
        background: #b33b55;
    }

    .cart-total {
        text-align: right;
        margin-top: 25px;
        color: #702b42;
        font-size: 20px;
        font-weight: bold;
    }

    .empty-cart {
        text-align: center;
        padding: 35px;
        color: #777;
    }

    .empty-cart a {
        color: #702b42;
    }
</style>

<div class="cart-page">
    <h1>Keranjang Belanja</h1>

    <div class="cart-box">

        <?php if(session('success')): ?>
            <p style="color:green"><?php echo e(session('success')); ?></p>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <p style="color:red"><?php echo e(session('error')); ?></p>
        <?php endif; ?>

        <?php if($details->count() > 0): ?>

            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cart-item">

                    <img
                        src="<?php echo e(asset('storage/produk/' . $item->gambar)); ?>"
                        alt="<?php echo e($item->nama_produk); ?>">

                    <div class="cart-info">
                        <h3><?php echo e($item->nama_produk); ?></h3>

                        <p>
                            Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?>

                        </p>

                        <form action="<?php echo e(route('cart.update', $item->id_detail_keranjang)); ?>"
                            method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <input type="number" name="jumlah"
                                value="<?php echo e($item->jumlah); ?>"
                                min="1" max="<?php echo e($item->stok); ?>" required>

                            <button class="btn-cart" type="submit">
                                Update
                            </button>
                        </form>

                        <p>
                            Subtotal: Rp
                            <?php echo e(number_format($item->harga * $item->jumlah, 0, ',', '.')); ?>

                        </p>
                    </div>

                    <form action="<?php echo e(route('cart.destroy', $item->id_detail_keranjang)); ?>"
                        method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <button type="submit" class="btn-cart btn-delete">
                            Hapus
                        </button>
                    </form>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="cart-total">
                Total: Rp
                <?php echo e(number_format($details->sum(fn($item) => $item->harga * $item->jumlah), 0, ',', '.')); ?>

            </div>

            <p style="text-align:right; margin-top:20px;">
                <a href="<?php echo e(route('produk.index')); ?>">Lanjut Belanja</a>
            </p>

        <?php else: ?>
            <div class="empty-cart">
                <h3>Keranjang masih kosong</h3>
                <p>Yuk, temukan parfum favoritmu!</p>
                <a href="<?php echo e(route('produk.index')); ?>">Lihat Produk</a>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/cart/index.blade.php ENDPATH**/ ?>