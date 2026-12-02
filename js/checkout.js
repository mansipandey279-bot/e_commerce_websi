/**
 * AURA LUXE — Checkout Controller
 * Validates shipping address, processes coupon discounts & sends order to PHP/MySQL backend
 */

const Checkout = {
  cart: [],
  subtotal: 0,
  discount: 0,
  shippingFee: 0,
  appliedCoupon: null,

  init() {
    this.loadCart();
    if (this.cart.length === 0) {
      alert('Your shopping bag is empty. Redirecting to storefront.');
      window.location.href = 'index.html';
      return;
    }

    this.checkDbStatus();
    this.calculateTotals();
    this.renderOrderReview();
    this.bindEvents();
  },

  async checkDbStatus() {
    const pill = document.getElementById('checkoutDbStatus');
    if (!pill) return;
    try {
      const resp = await fetch('api/status.php');
      const data = await resp.json();
      if (data.status === 'connected') {
        pill.className = 'db-pill connected';
        pill.innerHTML = '<span class="dot"></span><span>XAMPP MySQL Live</span>';
      } else {
        pill.className = 'db-pill';
        pill.innerHTML = '<span class="dot"></span><span>MySQL Offline (Will Auto-Sync)</span>';
      }
    } catch (e) {
      pill.className = 'db-pill';
      pill.innerHTML = '<span class="dot"></span><span>Local Queue Mode</span>';
    }
  },

  queuePendingOrder(payload) {
    try {
      const existing = JSON.parse(localStorage.getItem('aura_pending_orders') || '[]');
      if (!existing.some(o => o.order_number === payload.order_number)) {
        existing.push(payload);
        localStorage.setItem('aura_pending_orders', JSON.stringify(existing));
      }
    } catch (e) {}
  },

  loadCart() {
    try {
      const saved = localStorage.getItem('aura_cart');
      this.cart = saved ? JSON.parse(saved) : [];
    } catch (e) {
      this.cart = [];
    }
  },

  calculateTotals() {
    this.subtotal = this.cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    this.shippingFee = (this.subtotal >= 150) ? 0 : 15.00;
    
    if (this.appliedCoupon) {
      this.discount = (this.subtotal * this.appliedCoupon.discount_percent) / 100;
    } else {
      this.discount = 0;
    }

    const total = Math.max(0, this.subtotal - this.discount + this.shippingFee);

    document.getElementById('checkoutSubtotal').textContent = `$${this.subtotal.toFixed(2)}`;
    document.getElementById('checkoutShipping').textContent = (this.shippingFee === 0) ? 'Free' : `$${this.shippingFee.toFixed(2)}`;
    document.getElementById('checkoutDiscount').textContent = `-$${this.discount.toFixed(2)}`;
    document.getElementById('checkoutTotal').textContent = `$${total.toFixed(2)}`;

    const discountRow = document.getElementById('discountRow');
    if (discountRow) {
      discountRow.style.display = this.discount > 0 ? 'flex' : 'none';
    }
  },

  renderOrderReview() {
    const list = document.getElementById('checkoutItemList');
    if (!list) return;

    list.innerHTML = this.cart.map(item => `
      <div class="order-review-item">
        <div class="order-review-img">
          <img src="${item.image_url}" alt="${item.name}" />
        </div>
        <div class="order-review-info">
          <h5>${item.name}</h5>
          <span>Qty: ${item.quantity} × $${item.price.toFixed(2)}</span>
        </div>
        <div style="font-weight: 700; font-size: 0.95rem;">
          $${(item.price * item.quantity).toFixed(2)}
        </div>
      </div>
    `).join('');
  },

  async applyCoupon() {
    const codeInput = document.getElementById('couponCodeInput');
    const msgEl = document.getElementById('couponMessage');
    const code = codeInput.value.trim().toUpperCase();

    if (!code) {
      msgEl.textContent = 'Please enter a coupon code.';
      msgEl.style.color = '#ef4444';
      return;
    }

    try {
      const resp = await fetch('api/coupons.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ code: code, subtotal: this.subtotal })
      });

      const res = await resp.json();
      if (res.status === 'success') {
        this.appliedCoupon = res;
        this.calculateTotals();
        msgEl.textContent = `✓ ${res.message}`;
        msgEl.style.color = '#2e7d32';
      } else {
        msgEl.textContent = res.message || 'Invalid coupon code';
        msgEl.style.color = '#ef4444';
      }
    } catch (e) {
      // Offline fallback
      if (code === 'WELCOME10') {
        this.appliedCoupon = { code: 'WELCOME10', discount_percent: 10 };
        this.calculateTotals();
        msgEl.textContent = '✓ 10% Welcome discount applied!';
        msgEl.style.color = '#2e7d32';
      } else if (code === 'LUXURY20' && this.subtotal >= 200) {
        this.appliedCoupon = { code: 'LUXURY20', discount_percent: 20 };
        this.calculateTotals();
        msgEl.textContent = '✓ 20% Luxury discount applied!';
        msgEl.style.color = '#2e7d32';
      } else {
        msgEl.textContent = 'Try WELCOME10 or LUXURY20';
        msgEl.style.color = '#ef4444';
      }
    }
  },

  async submitOrder(e) {
    e.preventDefault();
    const btn = document.getElementById('placeOrderBtn');
    btn.disabled = true;
    btn.textContent = 'Securing & Processing Order...';

    const orderData = {
      customer_name: document.getElementById('custName').value.trim(),
      customer_email: document.getElementById('custEmail').value.trim(),
      customer_phone: document.getElementById('custPhone').value.trim(),
      shipping_address: document.getElementById('custAddress').value.trim(),
      city: document.getElementById('custCity').value.trim(),
      postal_code: document.getElementById('custPostal').value.trim(),
      coupon_code: this.appliedCoupon ? this.appliedCoupon.code : '',
      payment_method: document.querySelector('input[name="paymentMethod"]:checked')?.value || 'Credit Card',
      items: this.cart
    };

    try {
      const resp = await fetch('api/checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderData)
      });

      const res = await resp.json();
      if (res.status === 'success') {
        if (res.source !== 'mysql') {
          this.queuePendingOrder({ ...orderData, order_number: res.order_number });
        }
        // Clear cart
        localStorage.removeItem('aura_cart');
        // Store receipt details in sessionStorage for instant rendering
        sessionStorage.setItem('aura_last_order', JSON.stringify(res));
        // Redirect
        window.location.href = `order-success.html?order_number=${encodeURIComponent(res.order_number)}`;
      } else {
        alert(res.message || 'Error processing your order');
        btn.disabled = false;
        btn.textContent = 'Place Order & Complete Purchase →';
      }
    } catch (e) {
      // Local fallback receipt + queue for XAMPP MySQL sync
      const fallbackOrderNumber = 'AUR-' + Math.random().toString(36).substring(2, 8).toUpperCase();
      this.queuePendingOrder({ ...orderData, order_number: fallbackOrderNumber });
      const mockReceipt = {
        source: 'local_receipt',
        order_number: fallbackOrderNumber,
        customer_name: orderData.customer_name,
        customer_email: orderData.customer_email,
        shipping_address: orderData.shipping_address,
        city: orderData.city,
        postal_code: orderData.postal_code,
        payment_method: orderData.payment_method,
        subtotal: this.subtotal,
        discount_amount: this.discount,
        shipping_fee: this.shippingFee,
        total_amount: Math.max(0, this.subtotal - this.discount + this.shippingFee),
        items: this.cart,
        created_at: new Date().toLocaleString()
      };
      localStorage.removeItem('aura_cart');
      sessionStorage.setItem('aura_last_order', JSON.stringify(mockReceipt));
      window.location.href = `order-success.html?order_number=${fallbackOrderNumber}`;
    }
  },

  bindEvents() {
    const form = document.getElementById('checkoutForm');
    if (form) {
      form.addEventListener('submit', (e) => this.submitOrder(e));
    }

    const couponBtn = document.getElementById('applyCouponBtn');
    if (couponBtn) {
      couponBtn.addEventListener('click', () => this.applyCoupon());
    }
  }
};

document.addEventListener('DOMContentLoaded', () => Checkout.init());
