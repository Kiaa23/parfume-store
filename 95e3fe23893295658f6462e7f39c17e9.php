


<?php $__env->startSection('content'); ?>
<style>
    .auth-container {
        max-width: 430px;
        margin: 60px auto;
        padding: 35px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .auth-container h2 {
        text-align: center;
        color: #702b42;
        margin-bottom: 25px;
    }

    .auth-container input {
        width: 100%;
        padding: 12px;
        margin-bottom: 16px;
        border: 1px solid #e5d5da;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .auth-container button {
        width: 100%;
        padding: 12px;
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .auth-container p {
        text-align: center;
        color: #666;
        margin-top: 20px;
    }

    .auth-container a {
        color: #8b304e;
    }
</style>

<div class="auth-container">
    <h2>Login Pelanggan</h2>

    <?php if($errors->any()): ?>
        <p style="color:red"><?php echo e($errors->first()); ?></p>
    <?php endif; ?>

    <form action="<?php echo e(route('login.process')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <input type="email" name="email_user"
            placeholder="Email" value="<?php echo e(old('email_user')); ?>" required>

        <input type="password" name="password"
            placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar Sekarang</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\perfume-store\resources\views/auth/login.blade.php ENDPATH**/ ?>