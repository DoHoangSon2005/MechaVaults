<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h1>Đăng ký thành viên</h1>
            <p class="text-muted">Tạo tài khoản miễn phí để đặt hàng nhanh hơn</p>

            <form action="<?= route_url(['controller' => 'auth', 'action' => 'register']) ?>" method="POST">
                <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group">
                    <label for="r-name">Họ và tên *</label>
                    <input id="r-name" type="text" name="name" required placeholder="Nguyễn Văn A">
                </div>

                <div class="form-group">
                    <label for="r-email">Email *</label>
                    <input id="r-email" type="email" name="email" required placeholder="email@example.com">
                </div>

                <div class="form-group">
                    <label for="r-phone">Số điện thoại</label>
                    <input id="r-phone" type="tel" name="phone" placeholder="0901234567">
                </div>

                <div class="form-group">
                    <label for="r-pass">Mật khẩu (tối thiểu 6 ký tự) *</label>
                    <input id="r-pass" type="password" name="password" minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="r-pass2">Xác nhận mật khẩu *</label>
                    <input id="r-pass2" type="password" name="password_confirm" minlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Tạo tài khoản</button>
            </form>

            <p class="auth-switch">
                Đã có tài khoản? <a href="<?= route_url(['controller' => 'auth', 'action' => 'login']) ?>">Đăng nhập</a>
            </p>
        </div>
    </div>
</section>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
