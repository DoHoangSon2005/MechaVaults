    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div class="brand footer-brand">
                    <span class="brand-mark">MV</span>
                    <span class="brand-text">
                        <strong>MECHA VAULT</strong>
                        <small>Kiến trúc PHP MVC (Service &amp; Model)</small>
                    </span>
                </div>
                <p class="footer-desc">
                    Cửa hàng chuyên mô hình lắp ráp Gunpla (RG, MG, MGEX, PG) và robot biến hình Transformers (Masterpiece, Studio Series) chính hãng, đóng gói chống sốc 2 lớp chuẩn sưu tầm.
                </p>
            </div>
            <div>
                <h4>Danh mục nổi bật</h4>
                <ul>
                    <li><a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Gundam']) ?>">Gundam / Gunpla Bandai</a></li>
                    <li><a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'brand_group' => 'Transformers']) ?>">Transformers Takara &amp; Hasbro</a></li>
                    <li><a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'grade' => 'MG']) ?>">Master Grade (MG 1/100)</a></li>
                    <li><a href="<?= route_url(['controller' => 'product', 'action' => 'index', 'grade' => 'Masterpiece']) ?>">Transformers Masterpiece</a></li>
                </ul>
            </div>
            <div>
                <h4>Hỗ trợ &amp; Tài khoản</h4>
                <ul>
                    <li><a href="<?= route_url(['controller' => 'cart']) ?>">Giỏ hàng &amp; Thanh toán</a></li>
                    <li><a href="<?= route_url(['controller' => 'auth', 'action' => 'orders']) ?>">Tra cứu đơn hàng</a></li>
                    <li><a href="<?= route_url(['controller' => 'auth', 'action' => 'login']) ?>">Đăng nhập thành viên</a></li>
                    <li><a href="<?= route_url(['controller' => 'admin', 'action' => 'dashboard']) ?>">Khu vực Quản trị (Admin)</a></li>
                </ul>
            </div>
            <div>
                <h4>Liên hệ Mecha Vault</h4>
                <p>Hotline: <strong>1900 8868</strong></p>
                <p>Email: support@mechavault.vn</p>
                <p>Showroom: 128 Nguyễn Huệ, Q.1, TP.HCM</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                &copy; <?= date('Y') ?> Mecha Vault. Xây dựng theo cấu trúc PHP MVC (Models - Services - Controllers - Views).
            </div>
        </div>
    </footer>

    <div id="toast-container" class="toast-container"></div>
    <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
