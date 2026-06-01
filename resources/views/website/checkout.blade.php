@extends('website.layout.structure')

@section('title', 'Secure Checkout - Aroma Essence')

@section('extra_css')
  <style>
    .checkout-step {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.78rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted, #94a3b8);
    }
    .checkout-step.active { color: var(--gold-color, #D4AF37); }
    .checkout-step-divider { width: 40px; height: 1px; background: #e2e8f0; }
    .payment-option-card {
      border: 2px solid #e2e8f0;
      border-radius: 0;
      padding: 1rem;
      cursor: pointer;
      transition: border-color 0.2s;
    }
    .payment-option-card.selected { border-color: var(--gold-color, #D4AF37); }
    .order-item-row { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9; }
    .order-item-row:last-child { border-bottom: none; }
    .order-item-img { width: 56px; height: 56px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0; }
    .summary-line { display: flex; justify-content: space-between; align-items: center; padding: 0.4rem 0; font-size: 0.875rem; }
    .summary-line.total { font-size: 1rem; font-weight: 700; border-top: 2px solid #e2e8f0; padding-top: 0.75rem; margin-top: 0.5rem; }
    .trust-badge { display: flex; align-items: center; gap: 0.4rem; font-size: 0.72rem; color: #64748b; }
    .coupon-applied { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 0.5rem 0.75rem; font-size: 0.8rem; }
  </style>
@endsection

@section('content')
  <!-- Breadcrumb + Progress -->
  <section class="py-3 bg-light border-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item"><a href="cart.html">Cart</a></li>
              <li class="breadcrumb-item active">Checkout</li>
            </ol>
          </nav>
        </div>
        <div class="col-md-6 d-none d-md-flex justify-content-end align-items-center gap-2 mt-2 mt-md-0">
          <div class="checkout-step active"><i class="fa-solid fa-circle-check"></i> Cart</div>
          <div class="checkout-step-divider"></div>
          <div class="checkout-step active"><i class="fa-solid fa-circle-dot"></i> Checkout</div>
          <div class="checkout-step-divider"></div>
          <div class="checkout-step"><i class="fa-regular fa-circle"></i> Confirmed</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Checkout -->
  <section class="py-5">
    <div class="container">
      <form id="checkout-form" onsubmit="placeOrder(event)" novalidate>
        <div class="row g-4">

          <!-- LEFT: Billing + Payment -->
          <div class="col-lg-7">

            <!-- Billing Details -->
            <div class="card border-0 shadow-sm rounded-0 mb-4" data-aos="fade-up">
              <div class="card-body p-4">
                <h5 class="font-headings fw-bold mb-4 pb-2 border-bottom d-flex align-items-center gap-2">
                  <i class="fa-solid fa-location-dot text-gold"></i> Billing & Shipping
                </h5>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" id="billing-first-name" class="form-control rounded-0" placeholder="John" required>
                    <div class="invalid-feedback">First name is required.</div>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" id="billing-last-name" class="form-control rounded-0" placeholder="Doe" required>
                    <div class="invalid-feedback">Last name is required.</div>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" id="billing-email" class="form-control rounded-0" placeholder="john@example.com" required>
                    <div class="invalid-feedback">Valid email required.</div>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Phone <span class="text-danger">*</span></label>
                    <input type="tel" id="billing-phone" class="form-control rounded-0" placeholder="+1 234 567 890" required>
                    <div class="invalid-feedback">Phone number is required.</div>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Street Address <span class="text-danger">*</span></label>
                    <input type="text" id="billing-address" class="form-control rounded-0" placeholder="123 Luxury Ave, Suite 10" required>
                    <div class="invalid-feedback">Address is required.</div>
                  </div>
                  <div class="col-sm-5">
                    <label class="form-label small fw-semibold">City <span class="text-danger">*</span></label>
                    <input type="text" id="billing-city" class="form-control rounded-0" placeholder="New York" required>
                  </div>
                  <div class="col-sm-4">
                    <label class="form-label small fw-semibold">State</label>
                    <input type="text" id="billing-state" class="form-control rounded-0" placeholder="NY">
                  </div>
                  <div class="col-sm-3">
                    <label class="form-label small fw-semibold">ZIP <span class="text-danger">*</span></label>
                    <input type="text" id="billing-zip" class="form-control rounded-0" placeholder="10001" required>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="diff-shipping" onchange="toggleShippingBlock()">
                      <label class="form-check-label small" for="diff-shipping">Ship to a different address?</label>
                    </div>
                  </div>
                </div>

                <!-- Different shipping address (hidden by default) -->
                <div id="shipping-block" class="d-none mt-3 pt-3 border-top">
                  <h6 class="font-headings fw-bold mb-3">Shipping Address</h6>
                  <div class="row g-3">
                    <div class="col-12">
                      <input type="text" class="form-control rounded-0" placeholder="Shipping Street Address">
                    </div>
                    <div class="col-sm-5">
                      <input type="text" class="form-control rounded-0" placeholder="City">
                    </div>
                    <div class="col-sm-4">
                      <input type="text" class="form-control rounded-0" placeholder="State">
                    </div>
                    <div class="col-sm-3">
                      <input type="text" class="form-control rounded-0" placeholder="ZIP">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Order Notes -->
            <div class="card border-0 shadow-sm rounded-0 mb-4" data-aos="fade-up" data-aos-delay="50">
              <div class="card-body p-4">
                <h5 class="font-headings fw-bold mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                  <i class="fa-regular fa-note-sticky text-gold"></i> Order Notes
                </h5>
                <textarea id="order-notes" class="form-control rounded-0" rows="3" placeholder="Special instructions, gift messages, or delivery notes..."></textarea>
              </div>
            </div>

            <!-- Payment Method -->
            <div class="card border-0 shadow-sm rounded-0" data-aos="fade-up" data-aos-delay="100">
              <div class="card-body p-4">
                <h5 class="font-headings fw-bold mb-4 pb-2 border-bottom d-flex align-items-center gap-2">
                  <i class="fa-solid fa-shield-halved text-gold"></i> Payment Method
                </h5>

                <!-- Credit Card -->
                <div class="payment-option-card selected mb-3" id="pay-card-box" onclick="selectPaymentMethod('card')">
                  <div class="d-flex align-items-center gap-2 mb-3">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="pay-card" value="Credit Card" checked>
                    <label class="form-check-label fw-bold small mb-0" for="pay-card">Credit / Debit Card</label>
                    <div class="ms-auto d-flex gap-1">
                      <i class="fa-brands fa-cc-visa fs-4 text-primary"></i>
                      <i class="fa-brands fa-cc-mastercard fs-4 text-danger"></i>
                      <i class="fa-brands fa-cc-amex fs-4 text-info"></i>
                    </div>
                  </div>
                  <div id="card-inputs" class="row g-2">
                    <div class="col-12">
                      <input type="text" class="form-control form-control-sm rounded-0" placeholder="Card Number (e.g. 4111 2222 3333 4444)" maxlength="19">
                    </div>
                    <div class="col-6">
                      <input type="text" class="form-control form-control-sm rounded-0" placeholder="MM / YY" maxlength="5">
                    </div>
                    <div class="col-6">
                      <input type="text" class="form-control form-control-sm rounded-0" placeholder="CVV" maxlength="4">
                    </div>
                    <div class="col-12">
                      <input type="text" class="form-control form-control-sm rounded-0" placeholder="Cardholder Name">
                    </div>
                  </div>
                </div>

                <!-- PayPal -->
                <div class="payment-option-card mb-3" id="pay-paypal-box" onclick="selectPaymentMethod('paypal')">
                  <div class="d-flex align-items-center gap-2">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="pay-paypal" value="PayPal">
                    <label class="form-check-label fw-bold small mb-0" for="pay-paypal">PayPal</label>
                    <i class="fa-brands fa-cc-paypal fs-4 text-primary ms-auto"></i>
                  </div>
                  <p class="text-muted small mb-0 mt-2">You will be redirected to the secure PayPal portal to complete payment.</p>
                </div>

                <!-- COD -->
                <div class="payment-option-card" id="pay-cod-box" onclick="selectPaymentMethod('cod')">
                  <div class="d-flex align-items-center gap-2">
                    <input class="form-check-input mt-0" type="radio" name="paymentMethod" id="pay-cod" value="Cash on Delivery">
                    <label class="form-check-label fw-bold small mb-0" for="pay-cod">Cash on Delivery</label>
                    <i class="fa-solid fa-money-bill-wave text-success ms-auto"></i>
                  </div>
                  <p class="text-muted small mb-0 mt-2">Pay in cash when your order arrives at your doorstep.</p>
                </div>

                <!-- Security notice -->
                <div class="d-flex align-items-center gap-2 mt-3 text-muted small">
                  <i class="fa-solid fa-lock text-success"></i>
                  Your payment information is encrypted with 256-bit SSL security.
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: Order Summary -->
          <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-0 sticky-top" style="top: 80px;">
              <div class="card-body p-4">
                <h5 class="font-headings fw-bold mb-4 pb-2 border-bottom d-flex align-items-center gap-2">
                  <i class="fa-solid fa-bag-shopping text-gold"></i> Your Order
                </h5>

                <!-- Items List -->
                <div id="checkout-items-list" style="max-height: 280px; overflow-y: auto;">
                  <!-- Populated by cart.js -->
                  <div class="text-center text-muted small py-3">Loading items...</div>
                </div>

                <!-- Coupon -->
                <div class="mt-3 mb-3">
                  <div id="checkout-coupon-applied" class="d-none coupon-applied mb-2">
                    <i class="fa-solid fa-tag text-success me-1"></i>
                    <span id="checkout-coupon-label">Coupon applied</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="removeCouponFromCheckout()">Remove</button>
                  </div>
                  <div class="input-group">
                    <input type="text" id="checkout-coupon-input" class="form-control form-control-sm rounded-0" placeholder="Coupon code (e.g. WELCOME10)">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-0" onclick="applyCouponAtCheckout()">Apply</button>
                  </div>
                </div>

                <!-- Cost Summary -->
                <div id="checkout-cost-summary">
                  <!-- Populated by JS -->
                </div>

                <!-- Trust badges -->
                <div class="d-flex flex-wrap gap-3 mt-3 pt-3 border-top">
                  <div class="trust-badge"><i class="fa-solid fa-truck-fast text-gold"></i> Free shipping over $75</div>
                  <div class="trust-badge"><i class="fa-solid fa-rotate-left text-gold"></i> 14-day returns</div>
                  <div class="trust-badge"><i class="fa-solid fa-shield-halved text-gold"></i> Secure checkout</div>
                </div>

                <button type="submit" class="btn btn-premium w-100 py-3 mt-4 fw-bold" id="place-order-btn">
                  <i class="fa-solid fa-lock me-2"></i> Place Secure Order
                </button>
                <div class="text-center mt-3">
                  <a href="cart.html" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to Cart</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    // ─── Payment Method Selector ────────────────────────────────────────────────
    function selectPaymentMethod(method) {
      ['card', 'paypal', 'cod'].forEach(m => {
        const box = document.getElementById(`pay-${m}-box`);
        const radio = document.getElementById(`pay-${m}`);
        if (box) box.classList.remove('selected');
        if (radio) radio.checked = false;
      });
      const box = document.getElementById(`pay-${method}-box`);
      const radio = document.getElementById(`pay-${method}`);
      if (box) box.classList.add('selected');
      if (radio) radio.checked = true;

      const cardInputs = document.getElementById('card-inputs');
      if (cardInputs) {
        cardInputs.style.display = method === 'card' ? '' : 'none';
      }
    }

    // ─── Shipping Block Toggle ──────────────────────────────────────────────────
    function toggleShippingBlock() {
      const cb = document.getElementById('diff-shipping');
      const block = document.getElementById('shipping-block');
      if (block) block.classList.toggle('d-none', !cb.checked);
    }

    // ─── Coupon Handling ───────────────────────────────────────────────────────
    let checkoutDiscount = 0;

    function applyCouponAtCheckout() {
      const code = (document.getElementById('checkout-coupon-input').value || '').trim().toUpperCase();
      const coupons = JSON.parse(localStorage.getItem('aroma_coupons')) || [];
      const coupon = coupons.find(c => c.code.toUpperCase() === code && c.status === 'active');

      if (!coupon) {
        showToast('Invalid or expired coupon code.', 'danger');
        return;
      }

      const cart = JSON.parse(localStorage.getItem('aroma_cart')) || [];
      const products = JSON.parse(localStorage.getItem('aroma_products')) || [];
      let subtotal = cart.reduce((sum, item) => {
        const p = products.find(p => p.id === item.id);
        if (!p) return sum;
        return sum + (p.salePrice || p.price) * item.qty;
      }, 0);

      checkoutDiscount = coupon.type === 'percent'
        ? (subtotal * coupon.value / 100)
        : coupon.value;

      document.getElementById('checkout-coupon-applied').classList.remove('d-none');
      document.getElementById('checkout-coupon-label').innerText = `${coupon.code} — ${coupon.type === 'percent' ? coupon.value + '%' : '$' + coupon.value} off applied`;

      renderCheckoutSummary();
      showToast('Coupon applied successfully!', 'success');
    }

    function removeCouponFromCheckout() {
      checkoutDiscount = 0;
      document.getElementById('checkout-coupon-applied').classList.add('d-none');
      document.getElementById('checkout-coupon-input').value = '';
      renderCheckoutSummary();
      showToast('Coupon removed.', 'warning');
    }

    // ─── Render Checkout Items + Summary ──────────────────────────────────────
    function renderCheckoutSummary() {
      const cart = JSON.parse(localStorage.getItem('aroma_cart')) || [];
      const products = JSON.parse(localStorage.getItem('aroma_products')) || [];

      const itemsContainer = document.getElementById('checkout-items-list');
      const summaryContainer = document.getElementById('checkout-cost-summary');

      if (!itemsContainer || !summaryContainer) return;

      if (cart.length === 0) {
        itemsContainer.innerHTML = `
          <div class="text-center py-4">
            <i class="fa-solid fa-cart-xmark fs-2 text-muted mb-2"></i>
            <p class="text-muted small mb-0">Your cart is empty.</p>
            <a href="shop.html" class="btn btn-premium btn-sm mt-2">Shop Now</a>
          </div>`;
        summaryContainer.innerHTML = '';
        return;
      }

      let subtotal = 0;
      let itemsHTML = '';

      cart.forEach(item => {
        const p = products.find(pr => pr.id === item.id);
        if (!p) return;
        const price = p.salePrice || p.price;
        const lineTotal = price * item.qty;
        subtotal += lineTotal;

        itemsHTML += `
          <div class="order-item-row">
            <img src="${p.images[0]}" alt="${p.name}" class="order-item-img">
            <div class="flex-grow-1 overflow-hidden">
              <div class="fw-semibold small text-truncate font-headings">${p.name}</div>
              <div class="text-xs text-muted">${p.brand} &bull; Qty: ${item.qty}</div>
            </div>
            <div class="text-gold fw-bold small flex-shrink-0">${formatPrice(lineTotal)}</div>
          </div>`;
      });

      itemsContainer.innerHTML = itemsHTML;

      const shipping = subtotal >= 75 ? 0 : 8.99;
      const tax = subtotal * 0.08;
      const discount = checkoutDiscount;
      const total = subtotal + shipping + tax - discount;

      summaryContainer.innerHTML = `
        <div class="summary-line"><span class="text-muted">Subtotal</span><span>${formatPrice(subtotal)}</span></div>
        ${discount > 0 ? `<div class="summary-line text-success"><span><i class="fa-solid fa-tag me-1"></i>Discount</span><span>-${formatPrice(discount)}</span></div>` : ''}
        <div class="summary-line"><span class="text-muted">Shipping</span><span>${shipping === 0 ? '<span class="text-success fw-semibold">Free</span>' : formatPrice(shipping)}</span></div>
        <div class="summary-line"><span class="text-muted">Tax (8%)</span><span>${formatPrice(tax)}</span></div>
        <div class="summary-line total"><span class="font-headings">Total</span><span class="text-gold fs-5">${formatPrice(total)}</span></div>`;
    }

    // ─── Place Order ───────────────────────────────────────────────────────────
    function placeOrder(event) {
      event.preventDefault();

      const form = document.getElementById('checkout-form');

      // HTML5 validation
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        showToast('Please fill in all required fields.', 'warning');
        return;
      }

      const cart = JSON.parse(localStorage.getItem('aroma_cart')) || [];
      if (cart.length === 0) {
        showToast('Your cart is empty!', 'danger');
        return;
      }

      const products = JSON.parse(localStorage.getItem('aroma_products')) || [];
      const firstName = document.getElementById('billing-first-name').value.trim();
      const lastName  = document.getElementById('billing-last-name').value.trim();
      const email     = document.getElementById('billing-email').value.trim();
      const phone     = document.getElementById('billing-phone').value.trim();
      const address   = document.getElementById('billing-address').value.trim();
      const city      = document.getElementById('billing-city').value.trim();
      const zip       = document.getElementById('billing-zip').value.trim();
      const notes     = document.getElementById('order-notes').value.trim();
      const method    = document.querySelector('input[name="paymentMethod"]:checked')?.value || 'Credit Card';

      let subtotal = cart.reduce((sum, item) => {
        const p = products.find(p => p.id === item.id);
        return p ? sum + (p.salePrice || p.price) * item.qty : sum;
      }, 0);

      const shipping = subtotal >= 75 ? 0 : 8.99;
      const tax      = subtotal * 0.08;
      const total    = subtotal + shipping + tax - checkoutDiscount;

      const orders = JSON.parse(localStorage.getItem('aroma_orders')) || [];
      const orderId = `AE-${new Date().getFullYear()}-${Math.floor(1000 + Math.random() * 9000)}`;

      const newOrder = {
        id: orderId,
        customer: { name: `${firstName} ${lastName}`, email, phone, address: `${address}, ${city} ${zip}` },
        items: cart.map(item => {
          const p = products.find(p => p.id === item.id);
          return { id: item.id, name: p?.name || 'Unknown', qty: item.qty, price: p?.salePrice || p?.price || 0 };
        }),
        subtotal: parseFloat(subtotal.toFixed(2)),
        shipping: parseFloat(shipping.toFixed(2)),
        tax: parseFloat(tax.toFixed(2)),
        discount: parseFloat(checkoutDiscount.toFixed(2)),
        total: parseFloat(total.toFixed(2)),
        paymentMethod: method,
        status: 'pending',
        notes,
        date: new Date().toISOString().split('T')[0]
      };

      orders.push(newOrder);
      localStorage.setItem('aroma_orders', JSON.stringify(orders));

      // Reduce product stock
      cart.forEach(item => {
        const idx = products.findIndex(p => p.id === item.id);
        if (idx !== -1) products[idx].stock = Math.max(0, products[idx].stock - item.qty);
      });
      localStorage.setItem('aroma_products', JSON.stringify(products));

      // Push admin notification
      const notifs = JSON.parse(localStorage.getItem('aroma_notifications')) || [];
      notifs.unshift({ id: Date.now(), message: `New order ${orderId} placed by ${firstName} ${lastName}`, time: 'Just now', read: false, type: 'order' });
      localStorage.setItem('aroma_notifications', JSON.stringify(notifs));

      // Clear cart
      localStorage.removeItem('aroma_cart');
      sessionStorage.setItem('last_placed_order_id', orderId);

      // Disable button + redirect
      const btn = document.getElementById('place-order-btn');
      if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Processing...'; }

      showToast('Order placed successfully! Redirecting...', 'success');
      setTimeout(() => { window.location.href = 'order-success.html'; }, 1500);
    }

    // ─── Init ──────────────────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
      renderCheckoutSummary();
    });
  </script>
@endsection
