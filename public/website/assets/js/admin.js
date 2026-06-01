/* 
 * Aroma Essence - Admin Operations and Workflows
 */

document.addEventListener("DOMContentLoaded", () => {
  if (window.location.pathname.includes("admin/")) {
    initAdminPanel();
  }
});

function initAdminPanel() {
  renderDashboardStats();
  renderRecentOrdersTable();
  renderProductsTable();
  renderOrdersTable();
  renderCustomersTable();
  renderReviewsTable();
  renderCouponsTable();
  renderSubscribersTable();
  renderUsersTable();
}

// 1. Render Dashboard Main Stats
function renderDashboardStats() {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
  
  // Elements
  const revEl = document.getElementById("stat-revenue");
  const ordEl = document.getElementById("stat-orders");
  const custEl = document.getElementById("stat-customers");
  const prodEl = document.getElementById("stat-products");

  if (!revEl) return; // not on dashboard page

  // Calculations
  const activeOrders = orders.filter(o => o.status !== "Cancelled");
  const totalRevenue = activeOrders.reduce((sum, o) => sum + o.total, 0);
  
  const emails = orders.map(o => o.customer.email);
  const uniqueCustomers = [...new Set(emails)].length;

  // Render values
  revEl.innerText = formatPrice(totalRevenue);
  ordEl.innerText = orders.length;
  custEl.innerText = uniqueCustomers + 45; // adding seed count
  prodEl.innerText = products.length;
}

// 2. Render Recent Orders on Dashboard
function renderRecentOrdersTable() {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const container = document.getElementById("recent-orders-table-body");
  
  if (!container) return;

  if (orders.length === 0) {
    container.innerHTML = `<tr><td colspan="7" class="text-center">No orders found.</td></tr>`;
    return;
  }

  // Display top 5
  let html = "";
  orders.slice(0, 5).forEach(o => {
    const statusClass = getStatusBadgeClass(o.status);
    html += `
      <tr>
        <td class="fw-bold">${o.id}</td>
        <td>${o.customer.name}</td>
        <td>${o.items.map(i => `${i.name} (x${i.qty})`).join(', ')}</td>
        <td class="fw-bold">${formatPrice(o.total)}</td>
        <td><span class="status-badge ${statusClass}">${o.status}</span></td>
        <td>${o.date}</td>
        <td>
          <button class="btn btn-sm btn-premium-outline py-1 px-2" onclick="viewOrderDetails('${o.id}')"><i class="fa-regular fa-eye"></i></button>
        </td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

// 3. Products Table CRUD List
function renderProductsTable() {
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const container = document.getElementById("admin-products-table-body");
  
  if (!container) return;

  let html = "";
  products.forEach(p => {
    html += `
      <tr id="prod-row-${p.id}">
        <td><input type="checkbox" class="custom-checkbox-table"></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <img src="${p.images[0]}" alt="${p.name}" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
            <div>
              <h6 class="mb-0 small fw-bold font-headings">${p.name}</h6>
              <small class="text-muted">SKU: ${p.sku}</small>
            </div>
          </div>
        </td>
        <td>${p.category}</td>
        <td>${p.brand}</td>
        <td class="fw-bold">${formatPrice(p.salePrice ? p.salePrice : p.price)}</td>
        <td>
          <span class="badge ${p.stock > 10 ? 'bg-success' : p.stock > 0 ? 'bg-warning text-dark' : 'bg-danger'}">
            ${p.stock} left
          </span>
        </td>
        <td>
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" ${p.status === 'active' ? 'checked' : ''} onchange="toggleProductStatus(${p.id})">
          </div>
        </td>
        <td>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-premium-outline p-1" onclick="openEditProductModal(${p.id})" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
            <button class="btn btn-sm btn-danger text-white p-1" onclick="confirmDeleteProduct(${p.id})" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
          </div>
        </td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

// Toggle Product Active Status
function toggleProductStatus(id) {
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const idx = products.findIndex(p => p.id === id);
  if (idx > -1) {
    products[idx].status = products[idx].status === 'active' ? 'draft' : 'active';
    localStorage.setItem("aroma_products", JSON.stringify(products));
    showToast("Product status updated successfully.", "success");
  }
}

// Add Product Modal Handler
function handleAddProduct(event) {
  event.preventDefault();
  
  const name = document.getElementById("add-prod-name").value.trim();
  const category = document.getElementById("add-prod-category").value;
  const brand = document.getElementById("add-prod-brand").value;
  const sku = document.getElementById("add-prod-sku").value.trim();
  const price = parseFloat(document.getElementById("add-prod-price").value);
  const salePriceVal = document.getElementById("add-prod-sale-price").value;
  const salePrice = salePriceVal ? parseFloat(salePriceVal) : null;
  const stock = parseInt(document.getElementById("add-prod-stock").value);
  const description = document.getElementById("add-prod-desc").value.trim();
  
  if (!name || !sku || isNaN(price) || isNaN(stock)) {
    showToast("Please fill all required inputs correctly.", "warning");
    return;
  }

  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const newId = products.length > 0 ? Math.max(...products.map(p => p.id)) + 1 : 1;

  const newProduct = {
    id: newId,
    name: name,
    category: category,
    brand: brand,
    sku: sku,
    price: price,
    salePrice: salePrice,
    stock: stock,
    rating: 5.0,
    reviewsCount: 0,
    images: ["https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80"],
    description: description,
    notes: { top: "Lemon", heart: "Rose", base: "Vanilla" },
    tags: ["New", "Added"],
    status: "active",
    featured: false,
    newArrival: true,
    bestSeller: false
  };

  products.push(newProduct);
  localStorage.setItem("aroma_products", JSON.stringify(products));
  
  // Close modal and refresh table
  const modalEl = document.getElementById("addProductModal");
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();
  
  renderProductsTable();
  showToast(`Product "${name}" created successfully!`, "success");
  event.target.reset();
}

// Edit Product Modal Handler
let currentEditId = null;
function openEditProductModal(id) {
  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const p = products.find(prod => prod.id === id);
  if (!p) return;

  currentEditId = id;
  document.getElementById("edit-prod-name").value = p.name;
  document.getElementById("edit-prod-sku").value = p.sku;
  document.getElementById("edit-prod-category").value = p.category;
  document.getElementById("edit-prod-brand").value = p.brand;
  document.getElementById("edit-prod-price").value = p.price;
  document.getElementById("edit-prod-sale-price").value = p.salePrice || "";
  document.getElementById("edit-prod-stock").value = p.stock;
  document.getElementById("edit-prod-desc").value = p.description;

  const modal = new bootstrap.Modal(document.getElementById("editProductModal"));
  modal.show();
}

function handleEditProduct(event) {
  event.preventDefault();
  if (!currentEditId) return;

  const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  const idx = products.findIndex(p => p.id === currentEditId);
  if (idx === -1) return;

  products[idx].name = document.getElementById("edit-prod-name").value.trim();
  products[idx].sku = document.getElementById("edit-prod-sku").value.trim();
  products[idx].category = document.getElementById("edit-prod-category").value;
  products[idx].brand = document.getElementById("edit-prod-brand").value;
  products[idx].price = parseFloat(document.getElementById("edit-prod-price").value);
  const saleVal = document.getElementById("edit-prod-sale-price").value;
  products[idx].salePrice = saleVal ? parseFloat(saleVal) : null;
  products[idx].stock = parseInt(document.getElementById("edit-prod-stock").value);
  products[idx].description = document.getElementById("edit-prod-desc").value.trim();

  localStorage.setItem("aroma_products", JSON.stringify(products));
  
  const modalEl = document.getElementById("editProductModal");
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  renderProductsTable();
  showToast("Product updated successfully!", "success");
}

// Delete Product Handler
let currentDeleteId = null;
function confirmDeleteProduct(id) {
  currentDeleteId = id;
  const modal = new bootstrap.Modal(document.getElementById("deleteConfirmModal"));
  modal.show();
}

function executeDeleteProduct() {
  if (!currentDeleteId) return;
  let products = JSON.parse(localStorage.getItem("aroma_products")) || [];
  products = products.filter(p => p.id !== currentDeleteId);
  localStorage.setItem("aroma_products", JSON.stringify(products));

  const modalEl = document.getElementById("deleteConfirmModal");
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  renderProductsTable();
  showToast("Product deleted successfully.", "danger");
}

// 4. Orders Table List View
function renderOrdersTable() {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const container = document.getElementById("admin-orders-table-body");
  if (!container) return;

  let html = "";
  orders.forEach(o => {
    const statusClass = getStatusBadgeClass(o.status);
    html += `
      <tr>
        <td class="fw-bold">${o.id}</td>
        <td>${o.customer.name}</td>
        <td>${o.date}</td>
        <td>${formatPrice(o.total)}</td>
        <td>${o.paymentMethod}</td>
        <td><span class="status-badge ${statusClass}">${o.status}</span></td>
        <td>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-premium-outline p-1" onclick="viewOrderDetails('${o.id}')" title="Details"><i class="fa-regular fa-eye"></i></button>
            <select class="form-select form-select-sm" style="width: 120px;" onchange="updateOrderStatus('${o.id}', this.value)">
              <option value="Pending" ${o.status === 'Pending' ? 'selected' : ''}>Pending</option>
              <option value="Confirmed" ${o.status === 'Confirmed' ? 'selected' : ''}>Confirmed</option>
              <option value="Processing" ${o.status === 'Processing' ? 'selected' : ''}>Processing</option>
              <option value="Shipped" ${o.status === 'Shipped' ? 'selected' : ''}>Shipped</option>
              <option value="Delivered" ${o.status === 'Delivered' ? 'selected' : ''}>Delivered</option>
              <option value="Cancelled" ${o.status === 'Cancelled' ? 'selected' : ''}>Cancelled</option>
            </select>
          </div>
        </td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

// Update Order Status
function updateOrderStatus(orderId, newStatus) {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const idx = orders.findIndex(o => o.id === orderId);
  if (idx > -1) {
    orders[idx].status = newStatus;
    localStorage.setItem("aroma_orders", JSON.stringify(orders));
    showToast(`Order ${orderId} status changed to ${newStatus}`, "success");
    renderOrdersTable();
    renderRecentOrdersTable();
  }
}

// View Order Details Modal
function viewOrderDetails(orderId) {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const o = orders.find(ord => ord.id === orderId);
  if (!o) return;

  const modalBody = document.getElementById("order-details-modal-body");
  if (!modalBody) return;

  const itemsHtml = o.items.map(i => `
    <div class="d-flex justify-content-between mb-2 border-bottom pb-1 small">
      <span>${i.name} (x${i.qty})</span>
      <span>${formatPrice(i.price * i.qty)}</span>
    </div>
  `).join('');

  const timelineHtml = `
    <ul class="tracking-timeline mt-3">
      <li class="timeline-item completed">
        <div class="timeline-marker"></div>
        <div class="timeline-content py-2">
          <h6 class="mb-0 small fw-bold">Order Placed</h6>
          <span class="text-xs text-muted">${o.date}</span>
        </div>
      </li>
      <li class="timeline-item ${['Confirmed','Processing','Shipped','Delivered'].includes(o.status) ? 'completed' : 'active'}">
        <div class="timeline-marker"></div>
        <div class="timeline-content py-2">
          <h6 class="mb-0 small fw-bold">Payment Verified</h6>
          <span class="text-xs text-muted">Awaiting confirmation</span>
        </div>
      </li>
      <li class="timeline-item ${['Processing','Shipped','Delivered'].includes(o.status) ? 'completed' : ''}">
        <div class="timeline-marker"></div>
        <div class="timeline-content py-2">
          <h6 class="mb-0 small fw-bold">Processing Order</h6>
        </div>
      </li>
      <li class="timeline-item ${['Shipped','Delivered'].includes(o.status) ? 'completed' : ''}">
        <div class="timeline-marker"></div>
        <div class="timeline-content py-2">
          <h6 class="mb-0 small fw-bold">Shipped</h6>
        </div>
      </li>
      <li class="timeline-item ${o.status === 'Delivered' ? 'completed' : ''}">
        <div class="timeline-marker"></div>
        <div class="timeline-content py-2">
          <h6 class="mb-0 small fw-bold">Delivered</h6>
        </div>
      </li>
    </ul>
  `;

  modalBody.innerHTML = `
    <div class="invoice-container border p-4 bg-white">
      <div class="d-flex justify-content-between mb-4">
        <div>
          <h5 class="fw-bold font-headings mb-1">Aroma Essence</h5>
          <span class="text-xs text-muted">Discover Your Signature Fragrance</span>
        </div>
        <div class="text-end">
          <h6 class="fw-bold mb-0">INVOICE</h6>
          <small class="text-gold fw-bold">${o.id}</small>
        </div>
      </div>
      
      <div class="row g-3 mb-4">
        <div class="col-6">
          <span class="small text-muted d-block">Billed To:</span>
          <strong class="small">${o.customer.name}</strong><br>
          <span class="text-xs text-muted">${o.customer.address}</span><br>
          <span class="text-xs text-muted">${o.customer.phone}</span>
        </div>
        <div class="col-6 text-end">
          <span class="small text-muted d-block">Order Date:</span>
          <strong class="small">${o.date}</strong><br>
          <span class="small text-muted d-block mt-2">Payment Method:</span>
          <strong class="small">${o.paymentMethod}</strong>
        </div>
      </div>
      
      <h6 class="font-headings fw-bold border-bottom pb-2 mb-3">Order Items</h6>
      ${itemsHtml}
      
      <div class="row mt-4">
        <div class="col-6">
          <h6 class="font-headings fw-bold mb-2">Tracking Timeline</h6>
          ${timelineHtml}
        </div>
        <div class="col-6 text-end">
          <div class="d-flex justify-content-between mb-1 small">
            <span>Subtotal</span>
            <span>${formatPrice(o.subtotal)}</span>
          </div>
          ${o.discount > 0 ? `
            <div class="d-flex justify-content-between mb-1 small text-success">
              <span>Discount</span>
              <span>-${formatPrice(o.discount)}</span>
            </div>
          ` : ''}
          <div class="d-flex justify-content-between mb-1 small">
            <span>Tax (5%)</span>
            <span>${formatPrice(o.tax)}</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between">
            <strong class="fs-5">Grand Total</strong>
            <strong class="fs-5 text-gold">${formatPrice(o.total)}</strong>
          </div>
        </div>
      </div>
    </div>
  `;

  const modal = new bootstrap.Modal(document.getElementById("orderDetailsModal"));
  modal.show();
}

// 5. Customer management table
function renderCustomersTable() {
  const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
  const container = document.getElementById("admin-customers-table-body");
  if (!container) return;

  const customersMap = {};
  orders.forEach(o => {
    const email = o.customer.email;
    if (!customersMap[email]) {
      customersMap[email] = {
        name: o.customer.name,
        email: email,
        phone: o.customer.phone,
        totalSpent: 0,
        ordersCount: 0,
        lastOrderDate: o.date
      };
    }
    customersMap[email].totalSpent += o.total;
    customersMap[email].ordersCount += 1;
  });

  let html = "";
  Object.values(customersMap).forEach((c, idx) => {
    html += `
      <tr>
        <td>#AE-CUST-${1000 + idx}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-gold text-dark d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">
              ${c.name.charAt(0)}
            </div>
            <div>
              <h6 class="mb-0 small fw-bold font-headings">${c.name}</h6>
              <span class="text-muted text-xs">${c.email}</span>
            </div>
          </div>
        </td>
        <td>${c.phone}</td>
        <td class="fw-bold">${c.ordersCount} Orders</td>
        <td class="fw-bold text-gold">${formatPrice(c.totalSpent)}</td>
        <td>${c.lastOrderDate}</td>
      </tr>
    `;
  });

  container.innerHTML = html;
}

// 6. Reviews Management Table
function renderReviewsTable() {
  const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
  const container = document.getElementById("admin-reviews-table-body");
  if (!container) return;

  let html = "";
  reviews.forEach(r => {
    html += `
      <tr id="review-row-${r.id}">
        <td>#REV-${r.id}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div>
              <h6 class="mb-0 small fw-bold font-headings">${r.customerName}</h6>
              <small class="text-muted text-xs">${r.customerEmail}</small>
            </div>
          </div>
        </td>
        <td><strong>${r.productName}</strong></td>
        <td>
          <div class="rating-stars mb-1">
            ${'<i class="fa-solid fa-star"></i>'.repeat(r.rating)}
            ${'<i class="fa-regular fa-star"></i>'.repeat(5 - r.rating)}
          </div>
          <p class="mb-0 text-muted small text-wrap" style="max-width: 250px;">${r.comment}</p>
        </td>
        <td>
          <span class="badge ${r.status === 'approved' ? 'bg-success' : r.status === 'pending' ? 'bg-warning text-dark' : 'bg-danger'}">
            ${r.status}
          </span>
        </td>
        <td>
          <div class="d-flex gap-2">
            ${r.status === 'pending' ? `
              <button class="btn btn-sm btn-success text-white p-1" onclick="updateReviewStatus(${r.id}, 'approved')" title="Approve"><i class="fa-solid fa-check"></i></button>
              <button class="btn btn-sm btn-danger text-white p-1" onclick="updateReviewStatus(${r.id}, 'rejected')" title="Reject"><i class="fa-solid fa-xmark"></i></button>
            ` : ''}
            <button class="btn btn-sm btn-premium-outline p-1" onclick="openReplyModal(${r.id})" title="Reply"><i class="fa-regular fa-comment-dots"></i></button>
          </div>
        </td>
      </tr>
    `;
  });

  container.innerHTML = html;
}

function updateReviewStatus(id, newStatus) {
  const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
  const idx = reviews.findIndex(r => r.id === id);
  if (idx > -1) {
    reviews[idx].status = newStatus;
    localStorage.setItem("aroma_reviews", JSON.stringify(reviews));
    showToast(`Review status updated to ${newStatus}`, "success");
    renderReviewsTable();
  }
}

let currentReplyId = null;
function openReplyModal(id) {
  const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
  const r = reviews.find(rev => rev.id === id);
  if (!r) return;

  currentReplyId = id;
  document.getElementById("review-reply-text").value = r.reply || "";
  
  const modal = new bootstrap.Modal(document.getElementById("replyReviewModal"));
  modal.show();
}

function saveReviewReply(event) {
  event.preventDefault();
  if (!currentReplyId) return;

  const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
  const idx = reviews.findIndex(r => r.id === currentReplyId);
  if (idx === -1) return;

  const replyText = document.getElementById("review-reply-text").value.trim();
  reviews[idx].reply = replyText;
  reviews[idx].status = "approved"; // Automatically approve if replied to
  
  localStorage.setItem("aroma_reviews", JSON.stringify(reviews));
  
  const modalEl = document.getElementById("replyReviewModal");
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  renderReviewsTable();
  showToast("Reply saved successfully", "success");
}

// 7. Coupons management Table
function renderCouponsTable() {
  const coupons = JSON.parse(localStorage.getItem("aroma_coupons")) || [];
  const container = document.getElementById("admin-coupons-table-body");
  if (!container) return;

  let html = "";
  coupons.forEach(c => {
    html += `
      <tr>
        <td class="fw-bold text-gold">${c.code}</td>
        <td>${c.discountType === 'percentage' ? `${c.value}% Off` : `${formatPrice(c.value)} Off`}</td>
        <td>Min. Order ${formatPrice(c.minPurchase)}</td>
        <td>${c.expiryDate}</td>
        <td>${c.usedCount} times</td>
        <td>
          <span class="badge ${c.status === 'active' ? 'bg-success' : 'bg-secondary'}">${c.status}</span>
        </td>
        <td>
          <button class="btn btn-sm btn-danger text-white p-1" onclick="deleteCoupon(${c.id})"><i class="fa-regular fa-trash-can"></i></button>
        </td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

function handleAddCoupon(event) {
  event.preventDefault();
  const code = document.getElementById("coupon-code").value.trim().toUpperCase();
  const type = document.getElementById("coupon-type").value;
  const val = parseFloat(document.getElementById("coupon-value").value);
  const minVal = parseFloat(document.getElementById("coupon-min").value);
  const date = document.getElementById("coupon-expiry").value;

  if (!code || isNaN(val) || isNaN(minVal) || !date) {
    showToast("Please fill all required inputs correctly.", "warning");
    return;
  }

  const coupons = JSON.parse(localStorage.getItem("aroma_coupons")) || [];
  const newId = coupons.length > 0 ? Math.max(...coupons.map(c => c.id)) + 1 : 1;

  coupons.push({
    id: newId,
    code: code,
    discountType: type,
    value: val,
    minPurchase: minVal,
    expiryDate: date,
    status: "active",
    usedCount: 0
  });

  localStorage.setItem("aroma_coupons", JSON.stringify(coupons));
  
  const modalEl = document.getElementById("addCouponModal");
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  renderCouponsTable();
  showToast("Coupon created successfully!", "success");
  event.target.reset();
}

function deleteCoupon(id) {
  let coupons = JSON.parse(localStorage.getItem("aroma_coupons")) || [];
  coupons = coupons.filter(c => c.id !== id);
  localStorage.setItem("aroma_coupons", JSON.stringify(coupons));
  renderCouponsTable();
  showToast("Coupon deleted successfully.", "danger");
}

// 8. Subscribers Listing Table
function renderSubscribersTable() {
  const subs = JSON.parse(localStorage.getItem("aroma_subscribers")) || [];
  const container = document.getElementById("admin-subscribers-table-body");
  if (!container) return;

  let html = "";
  subs.forEach(s => {
    html += `
      <tr>
        <td>#SUB-${s.id}</td>
        <td>${s.email}</td>
        <td>${s.date}</td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

// 9. Users Table
function renderUsersTable() {
  const users = JSON.parse(localStorage.getItem("aroma_users")) || [];
  const container = document.getElementById("admin-users-table-body");
  if (!container) return;

  let html = "";
  users.forEach(u => {
    html += `
      <tr>
        <td>#AE-USER-${u.id}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <img src="${u.avatar}" alt="${u.name}" class="rounded-circle border" style="width: 32px; height: 32px; object-fit: cover;">
            <div>
              <h6 class="mb-0 small fw-bold font-headings">${u.name}</h6>
              <span class="text-xs text-muted">${u.email}</span>
            </div>
          </div>
        </td>
        <td>${u.role}</td>
        <td>
          <span class="badge ${u.status === 'active' ? 'bg-success' : 'bg-secondary'}">${u.status}</span>
        </td>
        <td>${u.date}</td>
      </tr>
    `;
  });
  container.innerHTML = html;
}

// Utils status badge classes helper
function getStatusBadgeClass(status) {
  switch (status) {
    case 'Pending': return 'badge-pending';
    case 'Confirmed': return 'badge-confirmed';
    case 'Processing': return 'badge-processing';
    case 'Shipped': return 'badge-shipped';
    case 'Delivered': return 'badge-delivered';
    case 'Cancelled': return 'badge-cancelled';
    default: return 'badge-pending';
  }
}

// Settings Saving Helper
function saveSettingsForm(event, type) {
  event.preventDefault();
  showToast(`${type} Settings saved successfully!`, "success");
}

// Profile details form save
function saveProfileDetails(event) {
  event.preventDefault();
  showToast("Profile details updated successfully!", "success");
}

function changeAdminPassword(event) {
  event.preventDefault();
  const current = document.getElementById("current-pass").value;
  const newPass = document.getElementById("new-pass").value;
  const confirmPass = document.getElementById("confirm-pass").value;

  if (newPass !== confirmPass) {
    showToast("Passwords do not match!", "danger");
    return;
  }
  showToast("Password updated successfully!", "success");
  event.target.reset();
}
