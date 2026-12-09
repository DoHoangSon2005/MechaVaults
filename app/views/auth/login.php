<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h1>Đăng nhập</h1>
            <p class="text-muted">Theo dõi đơn hàng và tích lũy ưu đãi thành viên Mecha Vault</p>

            <form action="<?= route_url(['controller' => 'auth', 'action' => 'login']) ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group">
                    <label for="l-email">Email</label>
                    <input id="l-email" type="email" name="email" required placeholder="khach@mechavault.vn">
                </div>

                <div class="form-group">
                    <label for="l-pass">Mật khẩu</label>
                    <input id="l-pass" type="password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Đăng nhập</button>
            </form>

            <div class="demo-accounts-box">
                <strong>Tài khoản trải nghiệm nhanh:</strong>
                <div>Khách hàng: <code>khach@mechavault.vn</code> / <code>123456</code></div>
                <div>Admin: <code>admin@mechavault.vn</code> / <code>admin123</code></div>
            </div>

            <p class="auth-switch">
                Chưa có tài khoản? <a href="<?= route_url(['controller' => 'auth', 'action' => 'register']) ?>">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
