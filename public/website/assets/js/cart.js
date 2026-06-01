/* 
 * Aroma Essence - Cart, Wishlist & Checkout Core Operations
 */

// Initialize Cart arrays if not exist
if (!localStorage.getItem("aroma_cart")) {
  localStorage.setItem("aroma_cart", JSON.stringify([]));
}
if (!localStorage.getItem("aroma_wishlist")) {
  localStorage.setItem("aroma_wishlist", JSON.stringify([]));
}

// Add to Cart Function
function addToCart(productId, qty = 1, showAlert = true) {
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const product = products.find(p => p.id === parseInt(productId));
  
  if (!product) {
    if (showAlert) showToast("Product not found!", "danger");
    return;
  }

  if (product.stock < qty) {
    if (showAlert) showToast(`Insufficient stock! Only ${product.stock} left.`, "warning");
    return;
  }

  let cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  const existingItemIndex = cart.findIndex(item => item.id === product.id);

  if (existingItemIndex > -1) {
    if (cart[existingItemIndex].qty + qty > product.stock) {
      if (showAlert) showToast(`Cannot add more. Exceeds available stock.`, "warning");
      return;
    }
    cart[existingItemIndex].qty += qty;
  } else {
    const itemPrice = product.salePrice ? product.salePrice : product.price;
    cart.push({
      id: product.id,
      name: product.name,
      sku: product.sku,
      price: itemPrice,
      image: product.images[0],
      qty: qty
    });
  }

  localStorage.setItem("aroma_cart", JSON.stringify(cart));
  updateCartBadges();
  
  if (showAlert) {
    showToast(`Added "${product.name}" to your cart!`, "success");
  }
}

// Remove from Cart
function removeFromCart(productId) {
  let cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  cart = cart.filter(item => item.id !== parseInt(productId));
  localStorage.setItem("aroma_cart", JSON.stringify(cart));
  updateCartBadges();
  showToast("Item removed from cart.", "info");
  
  // Re-render cart page if on it
  if (window.location.pathname.includes("cart.html")) {
    renderCartPage();
  }
}

// Update Quantity
function updateQuantity(productId, qty) {
  let cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const product = products.find(p => p.id === parseInt(productId));

  const itemIndex = cart.findIndex(item => item.id === parseInt(productId));
  if (itemIndex > -1) {
    if (qty > product.stock) {
      showToast(`Only ${product.stock} items available in stock.`, "warning");
      cart[itemIndex].qty = product.stock;
    } else if (qty <= 0) {
      removeFromCart(productId);
      return;
    } else {
      cart[itemIndex].qty = parseInt(qty);
    }
    localStorage.setItem("aroma_cart", JSON.stringify(cart));
    updateCartBadges();
    
    if (window.location.pathname.includes("cart.html")) {
      renderCartPage();
    }
  }
}

// Add to Wishlist
function addToWishlist(productId) {
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const product = products.find(p => p.id === parseInt(productId));
  
  if (!product) return;

  let wishlist = JSON.parse(localStorage.getItem("aroma_wishlist")) || [];
  const exists = wishlist.some(item => item.id === product.id);

  if (!exists) {
    const itemPrice = product.salePrice ? product.salePrice : product.price;
    wishlist.push({
      id: product.id,
      name: product.name,
      price: itemPrice,
      image: product.images[0]
    });
    localStorage.setItem("aroma_wishlist", JSON.stringify(wishlist));
    updateCartBadges();
    showToast(`Added "${product.name}" to your wishlist!`, "success");
  } else {
    showToast(`"${product.name}" is already in your wishlist.`, "info");
  }
}

// Remove from Wishlist
function removeFromWishlist(productId) {
  let wishlist = JSON.parse(localStorage.getItem("aroma_wishlist")) || [];
  wishlist = wishlist.filter(item => item.id !== parseInt(productId));
  localStorage.setItem("aroma_wishlist", JSON.stringify(wishlist));
  updateCartBadges();
  showToast("Removed from wishlist.", "info");

  if (window.location.pathname.includes("wishlist.html")) {
    renderWishlistPage();
  }
}

// Apply Coupon Helper
function applyDiscountCoupon(code) {
  const coupons = JSON.parse(localStorage.getItem("aroma_coupons")) || [];
  const coupon = coupons.find(c => c.code.toUpperCase() === code.trim().toUpperCase() && c.status === "active");

  if (!coupon) {
    showToast("Invalid or expired coupon code.", "danger");
    return null;
  }

  // Set active coupon code in sessionStorage
  sessionStorage.setItem("applied_coupon", JSON.stringify(coupon));
  showToast(`Coupon "${coupon.code}" applied successfully!`, "success");
  return coupon;
}

// Render Cart Page Dynamic Details
function renderCartPage() {
  const cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  const tableBody = document.getElementById("cart-table-body");
  const cartSummary = document.getElementById("cart-summary-card");

  if (!tableBody) return;

  if (cart.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="5" class="text-center py-5">
          <i class="fa-solid fa-bag-shopping text-muted fs-1 mb-3"></i>
          <h5>Your cart is empty</h5>
          <p class="text-muted small">Looks like you haven't added any luxury fragrances yet.</p>
          <a href="shop.html" class="btn btn-premium mt-3">Shop Now</a>
        </td>
      </tr>
    `;
    if (cartSummary) cartSummary.innerHTML = "";
    return;
  }

  let tableHtml = "";
  let subtotal = 0;

  cart.forEach(item => {
    const itemTotal = item.price * item.qty;
    subtotal += itemTotal;
    tableHtml += `
      <tr>
        <td>
          <div class="d-flex align-items-center gap-3">
            <img src="${item.image}" alt="${item.name}" class="border" style="width: 70px; height: 70px; object-fit: cover;">
            <div>
              <h6 class="mb-1 font-headings fw-bold">${item.name}</h6>
              <small class="text-muted">SKU: ${item.sku}</small>
            </div>
          </div>
        </td>
        <td>${formatPrice(item.price)}</td>
        <td>
          <div class="input-group" style="width: 120px;">
            <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${item.id}, ${item.qty - 1})">-</button>
            <input type="text" class="form-control text-center py-1 cart-qty-input border-secondary" value="${item.qty}" readonly>
            <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${item.id}, ${item.qty + 1})">+</button>
          </div>
        </td>
        <td class="fw-bold">${formatPrice(itemTotal)}</td>
        <td>
          <a href="javascript:void(0)" onclick="removeFromCart(${item.id})" class="text-danger"><i class="fa-regular fa-trash-can"></i></a>
        </td>
      </tr>
    `;
  });

  tableBody.innerHTML = tableHtml;

  // Render Cost Summary
  const coupon = JSON.parse(sessionStorage.getItem("applied_coupon"));
  let discount = 0;
  
  if (coupon) {
    if (subtotal >= coupon.minPurchase) {
      if (coupon.discountType === "percentage") {
        discount = (subtotal * coupon.value) / 100;
      } else {
        discount = coupon.value;
      }
    } else {
      sessionStorage.removeItem("applied_coupon");
      showToast(`Coupon removed. Min order value for coupon is ${formatPrice(coupon.minPurchase)}`, "warning");
    }
  }

  const shipping = subtotal > 50 ? 0.00 : 15.00;
  const tax = (subtotal - discount) * 0.05; // 5% flat tax rate
  const total = subtotal - discount + shipping + tax;

  if (cartSummary) {
    cartSummary.innerHTML = `
      <div class="card border rounded-0">
        <div class="card-body p-4">
          <h5 class="font-headings fw-bold mb-4">Cart Summary</h5>
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <span>${formatPrice(subtotal)}</span>
          </div>
          ${discount > 0 ? `
            <div class="d-flex justify-content-between mb-2 text-success">
              <span>Discount (${coupon.code})</span>
              <span>-${formatPrice(discount)}</span>
            </div>
          ` : ""}
          <div class="d-flex justify-content-between mb-2">
            <span>Shipping</span>
            <span>${shipping === 0 ? "FREE" : formatPrice(shipping)}</span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span>Taxes (5%)</span>
            <span>${formatPrice(tax)}</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-4">
            <strong class="fs-5">Total</strong>
            <strong class="fs-5 text-gold">${formatPrice(total)}</strong>
          </div>
          
          <div class="mb-4">
            <div class="input-group">
              <input type="text" id="coupon-code-input" class="form-control rounded-0" placeholder="Coupon Code" value="${coupon ? coupon.code : ''}">
              <button class="btn btn-premium-outline rounded-0 px-3" onclick="handleCouponApply()">Apply</button>
            </div>
          </div>
          
          <a href="checkout.html" class="btn btn-premium w-100 py-3">Proceed To Checkout</a>
        </div>
      </div>
    `;
  }
}

function handleCouponApply() {
  const input = document.getElementById("coupon-code-input");
  if (input && input.value) {
    const code = input.value.trim();
    const couponApplied = applyDiscountCoupon(code);
    if (couponApplied) {
      renderCartPage();
    }
  }
}

// Render Wishlist Page Dynamic Details
function renderWishlistPage() {
  const wishlist = JSON.parse(localStorage.getItem("aroma_wishlist")) || [];
  const container = document.getElementById("wishlist-items-container");

  if (!container) return;

  if (wishlist.length === 0) {
    container.innerHTML = `
      <div class="col-12 text-center py-5 border">
        <i class="fa-regular fa-heart text-muted fs-1 mb-3"></i>
        <h5>Your wishlist is empty</h5>
        <p class="text-muted small">Save products that catch your eye in the boutique.</p>
        <a href="shop.html" class="btn btn-premium mt-3">Shop Now</a>
      </div>
    `;
    return;
  }

  let html = "";
  wishlist.forEach(item => {
    html += `
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card product-card">
          <div class="product-image-container">
            <img src="${item.image}" alt="${item.name}" class="product-image">
            <div class="card-actions">
              <a href="javascript:void(0)" onclick="addToCart(${item.id}); removeFromWishlist(${item.id});" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping"></i></a>
              <a href="javascript:void(0)" onclick="removeFromWishlist(${item.id})" class="action-btn text-danger" title="Remove from Wishlist"><i class="fa-solid fa-heart-crack"></i></a>
            </div>
          </div>
          <div class="card-body p-3 text-center">
            <h6 class="mb-1 fw-bold font-headings">${item.name}</h6>
            <span class="text-gold fw-bold">${formatPrice(item.price)}</span>
          </div>
        </div>
      </div>
    `;
  });

  container.innerHTML = html;
}

// Render Checkout Page Dynamic Summaries
function renderCheckoutPage() {
  const cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  const itemsContainer = document.getElementById("checkout-items-list");
  const costContainer = document.getElementById("checkout-cost-summary");

  if (!itemsContainer) return;

  if (cart.length === 0) {
    window.location.href = "cart.html";
    return;
  }

  let itemsHtml = "";
  let subtotal = 0;

  cart.forEach(item => {
    const itemTotal = item.price * item.qty;
    subtotal += itemTotal;
    itemsHtml += `
      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div class="d-flex align-items-center gap-2">
          <img src="${item.image}" alt="${item.name}" class="border" style="width: 50px; height: 50px; object-fit: cover;">
          <div>
            <h6 class="mb-0 small fw-bold font-headings">${item.name}</h6>
            <span class="text-xs text-muted">Qty: ${item.qty}</span>
          </div>
        </div>
        <span class="small fw-bold">${formatPrice(itemTotal)}</span>
      </div>
    `;
  });

  itemsContainer.innerHTML = itemsHtml;

  const coupon = JSON.parse(sessionStorage.getItem("applied_coupon"));
  let discount = 0;

  if (coupon) {
    if (subtotal >= coupon.minPurchase) {
      if (coupon.discountType === "percentage") {
        discount = (subtotal * coupon.value) / 100;
      } else {
        discount = coupon.value;
      }
    }
  }

  const shipping = subtotal > 50 ? 0.00 : 15.00;
  const tax = (subtotal - discount) * 0.05;
  const total = subtotal - discount + shipping + tax;

  if (costContainer) {
    costContainer.innerHTML = `
      <div class="d-flex justify-content-between mb-2">
        <span>Subtotal</span>
        <span>${formatPrice(subtotal)}</span>
      </div>
      ${discount > 0 ? `
        <div class="d-flex justify-content-between mb-2 text-success">
          <span>Discount (${coupon.code})</span>
          <span>-${formatPrice(discount)}</span>
        </div>
      ` : ""}
      <div class="d-flex justify-content-between mb-2">
        <span>Shipping</span>
        <span>${shipping === 0 ? "FREE" : formatPrice(shipping)}</span>
      </div>
      <div class="d-flex justify-content-between mb-3">
        <span>Taxes (5%)</span>
        <span>${formatPrice(tax)}</span>
      </div>
      <hr>
      <div class="d-flex justify-content-between mb-0">
        <strong class="fs-5">Grand Total</strong>
        <strong class="fs-5 text-gold" id="checkout-grand-total">${formatPrice(total)}</strong>
      </div>
    `;
  }
}

// Complete Order & Place Checkout
function placeOrder(event) {
  event.preventDefault();
  
  const cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  if (cart.length === 0) {
    showToast("Your cart is empty. Cannot place order.", "danger");
    return;
  }

  // Gather Form Inputs
  const firstName = document.getElementById("billing-first-name").value.trim();
  const lastName = document.getElementById("billing-last-name").value.trim();
  const email = document.getElementById("billing-email").value.trim();
  const phone = document.getElementById("billing-phone").value.trim();
  const address = document.getElementById("billing-address").value.trim();
  const city = document.getElementById("billing-city").value.trim();
  const zip = document.getElementById("billing-zip").value.trim();
  const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;

  if (!firstName || !lastName || !email || !phone || !address || !city || !zip) {
    showToast("Please fill in all billing information fields.", "warning");
    return;
  }

  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  let subtotal = 0;
  const items = [];

  // Verify and Decrement Stock
  for (let item of cart) {
    const p = products.find(prod => prod.id === item.id);
    if (!p || p.stock < item.qty) {
      showToast(`Item "${item.name}" is out of stock. Cannot proceed.`, "danger");
      return;
    }
    p.stock -= item.qty; // Decrement quantity
    subtotal += item.price * item.qty;
    items.push({
      id: item.id,
      name: item.name,
      qty: item.qty,
      price: item.price
    });
  }

  const coupon = JSON.parse(sessionStorage.getItem("applied_coupon"));
  let discount = 0;
  if (coupon) {
    if (subtotal >= coupon.minPurchase) {
      if (coupon.discountType === "percentage") {
        discount = (subtotal * coupon.value) / 100;
      } else {
        discount = coupon.value;
      }
      
      // Update coupon usage count
      const coupons = JSON.parse(localStorage.getItem("aroma_coupons")) || [];
      const cpIndex = coupons.findIndex(c => c.id === coupon.id);
      if (cpIndex > -1) {
        coupons[cpIndex].usedCount += 1;
        localStorage.setItem("aroma_coupons", JSON.stringify(coupons));
      }
    }
  }

  const shipping = subtotal > 50 ? 0.00 : 15.00;
  const tax = (subtotal - discount) * 0.05;
  const total = subtotal - discount + shipping + tax;

  const orderId = "AE-" + new Date().getFullYear() + "-" + Math.floor(1000 + Math.random() * 9000);
  
  const orderObj = {
    id: orderId,
    customer: {
      name: `${firstName} ${lastName}`,
      email: email,
      phone: phone,
      address: `${address}, ${city}, ZIP ${zip}`
    },
    items: items,
    subtotal: subtotal,
    discount: discount,
    tax: tax,
    total: total,
    paymentMethod: paymentMethod,
    status: "Pending",
    date: new Date().toISOString().split('T')[0]
  };

  // Add Order to DB
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  orders.unshift(orderObj); // Add to beginning of orders list
  localStorage.setItem("aroma_orders", JSON.stringify(orders));

  // Save product changes (stock decrement)
  localStorage.setItem("aroma_products", JSON.stringify(products));

  // Add Notification for Admin Dashboard
  const notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
  notifs.unshift({
    id: Date.now(),
    message: `New Order received from ${firstName} ${lastName} (${orderId})`,
    time: "Just now",
    read: false,
    type: "order"
  });
  localStorage.setItem("aroma_notifications", JSON.stringify(notifs));

  // Clear Session states and Cart
  localStorage.setItem("aroma_cart", JSON.stringify([]));
  sessionStorage.removeItem("applied_coupon");
  
  // Set current placed order ID in sessionStorage to show on success screen
  sessionStorage.setItem("last_placed_order_id", orderId);
  
  // Redirect
  window.location.href = "order-success.html";
}
