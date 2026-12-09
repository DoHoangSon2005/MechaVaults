document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.body.dataset.csrf || '';
    const cartBadge = document.getElementById('header-cart-count');
    const toastContainer = document.getElementById('toast-container');

    function showToast(message) {
        if (!toastContainer) return;
        const el = document.createElement('div');
        el.className = 'toast';
        el.textContent = message;
        toastContainer.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.25s ease';
            setTimeout(() => el.remove(), 260);
        }, 2800);
    }

    async function postAddToCart(productId, quantity, actionUrl) {
        const formData = new FormData();
        formData.append('_csrf_token', csrfToken);
        formData.append('product_id', productId);
        formData.append('quantity', quantity);

        const res = await fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await res.json();
        if (data && data.ok) {
            if (cartBadge) {
                cartBadge.textContent = String(data.cart_count);
            }
            showToast(data.message || 'Đã thêm vào giỏ hàng!');
        } else {
            showToast((data && data.message) || 'Không thể thêm vào giỏ hàng.');
        }
    }

    // Quick add on product cards
    document.querySelectorAll('.js-add-cart-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const pid = form.querySelector('input[name="product_id"]')?.value;
            const qty = form.querySelector('input[name="quantity"]')?.value || '1';
            try {
                await postAddToCart(pid, qty, form.action);
            } catch {
                form.submit();
            }
        });
    });

    // Quick add button on product detail page
    document.querySelectorAll('.js-quick-add').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const form = btn.closest('form');
            if (!form) return;
            const pid = btn.dataset.productId;
            const qty = form.querySelector('.qty-input')?.value || '1';
            try {
                await postAddToCart(pid, qty, form.action);
            } catch {
                form.submit();
            }
        });
    });

    // Quantity +/- stepper on product detail page
    document.querySelectorAll('.qty-control').forEach((wrap) => {
        const input = wrap.querySelector('.qty-input');
        if (!input) return;
        wrap.querySelectorAll('.qty-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const step = parseInt(btn.dataset.qtyStep || '0', 10);
                const min = parseInt(input.min || '1', 10);
                const max = parseInt(input.max || '99', 10);
                const current = parseInt(input.value || '1', 10);
                input.value = String(Math.max(min, Math.min(max, current + step)));
            });
        });
    });
});
