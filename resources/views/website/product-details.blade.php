@extends('website.layout.structure')

@section('title', 'Fragrance Details - Aroma Essence')

@section('content')
  <!-- Main Product Detail -->
  <section class="py-5">
    <div class="container" id="product-detail-container">
      <!-- Loaded dynamically via JS -->
    </div>
  </section>

  <!-- Related Products Section -->
  <section class="py-5 border-top">
    <div class="container">
      <h4 class="font-headings fw-bold mb-4">Related Fragrances</h4>
      <div class="row g-4" id="related-products-list">
        <!-- Loaded dynamically via JS -->
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    let currentProduct = null;

    document.addEventListener("DOMContentLoaded", () => {
      const params = new URLSearchParams(window.location.search);
      const productId = parseInt(params.get("id")) || 1;
      
      loadProductDetails(productId);
    });

    function loadProductDetails(id) {
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      currentProduct = products.find(p => p.id === id);

      if (!currentProduct) {
        document.getElementById("product-detail-container").innerHTML = `
          <div class="text-center py-5">
            <h3>Fragrance Not Found</h3>
            <p class="text-muted">The requested fragrance does not exist in our catalog.</p>
            <a href="shop.html" class="btn btn-premium mt-3">Back to Shop</a>
          </div>
        `;
        return;
      }

      // Update Title
      document.title = `${currentProduct.name} - Aroma Essence`;

      const detailContainer = document.getElementById("product-detail-container");
      
      const itemPrice = currentProduct.salePrice ? currentProduct.salePrice : currentProduct.price;
      const priceHTML = currentProduct.salePrice ? `
        <span class="text-danger fs-3 fw-bold">${formatPrice(currentProduct.salePrice)}</span>
        <span class="text-decoration-line-through text-muted fs-5 ms-3">${formatPrice(currentProduct.price)}</span>
      ` : `<span class="text-gold fs-3 fw-bold">${formatPrice(currentProduct.price)}</span>`;

      // Rating Stars
      const starsHTML = `
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="rating-stars">
            ${'<i class="fa-solid fa-star"></i>'.repeat(Math.round(currentProduct.rating))}
            ${'<i class="fa-regular fa-star"></i>'.repeat(5 - Math.round(currentProduct.rating))}
          </div>
          <span class="small text-muted">(${currentProduct.reviewsCount} Customer Reviews)</span>
        </div>
      `;

      // Thumbnails
      const thumbsHTML = currentProduct.images.map((img, i) => `
        <div class="col-3">
          <img src="${img}" alt="Thumbnail ${i}" class="img-fluid border thumbnail-selector cursor-pointer ${i===0?'border-dark':''}" onclick="swapDetailImage('${img}', this)">
        </div>
      `).join('');

      // Reviews
      const allReviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
      const productReviews = allReviews.filter(r => r.productId === currentProduct.id && r.status === 'approved');

      const reviewsListHTML = productReviews.length === 0 ? `
        <p class="text-muted small">No approved reviews for this fragrance yet. Be the first to leave a review!</p>
      ` : productReviews.map(r => `
        <div class="border-bottom pb-3 mb-3">
          <div class="d-flex justify-content-between mb-1">
            <h6 class="mb-0 fw-bold font-headings">${r.customerName}</h6>
            <span class="text-xs text-muted">${r.date}</span>
          </div>
          <div class="rating-stars mb-2">
            ${'<i class="fa-solid fa-star"></i>'.repeat(r.rating)}
            ${'<i class="fa-regular fa-star"></i>'.repeat(5 - r.rating)}
          </div>
          <p class="small text-muted mb-1">${r.comment}</p>
          ${r.reply ? `
            <div class="bg-light p-3 border-start border-gold mt-2">
              <strong class="small d-block text-gold">Response from Aroma Essence:</strong>
              <p class="mb-0 small text-muted">${r.reply}</p>
            </div>
          ` : ''}
        </div>
      `).join('');

      detailContainer.innerHTML = `
        <div class="row g-5">
          <!-- Images Column -->
          <div class="col-lg-6">
            <div class="product-zoom-container mb-3" onmousemove="zoomImage(event)" onmouseleave="resetZoomImage()">
              <img id="primary-detail-image" src="${currentProduct.images[0]}" alt="${currentProduct.name}" class="img-fluid">
            </div>
            <div class="row g-2">
              ${thumbsHTML}
            </div>
          </div>
          
          <!-- Text/Details Column -->
          <div class="col-lg-6">
            <span class="text-gold fw-bold text-uppercase tracking-wider small d-block mb-1">${currentProduct.brand}</span>
            <h1 class="font-headings fw-bold mb-2">${currentProduct.name}</h1>
            ${starsHTML}
            <div class="mb-3">${priceHTML}</div>
            
            <p class="text-muted small mb-4">${currentProduct.description}</p>
            
            <!-- Variants -->
            <div class="mb-4">
              <h6 class="filter-title-sub">Select Volume</h6>
              <div class="d-flex gap-2">
                <button class="variant-btn active">50ml</button>
                <button class="variant-btn">100ml</button>
                <button class="variant-btn">150ml</button>
              </div>
            </div>

            <!-- Notes System -->
            <div class="mb-4">
              <h6 class="filter-title-sub">Fragrance Notes</h6>
              <div class="row g-3">
                <div class="col-4">
                  <div class="fragrance-note-badge">
                    <i class="fa-solid fa-feather-pointed note-icon"></i>
                    <strong class="d-block small">Top Notes</strong>
                    <span class="text-xs text-muted">${currentProduct.notes.top}</span>
                  </div>
                </div>
                <div class="col-4">
                  <div class="fragrance-note-badge">
                    <i class="fa-solid fa-heart note-icon"></i>
                    <strong class="d-block small">Heart Notes</strong>
                    <span class="text-xs text-muted">${currentProduct.notes.heart}</span>
                  </div>
                </div>
                <div class="col-4">
                  <div class="fragrance-note-badge">
                    <i class="fa-solid fa-anchor note-icon"></i>
                    <strong class="d-block small">Base Notes</strong>
                    <span class="text-xs text-muted">${currentProduct.notes.base}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Actions -->
            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="input-group" style="width: 120px;">
                <button class="btn btn-outline-secondary" onclick="adjustQtyInput(-1)">-</button>
                <input type="text" id="detail-qty-input" class="form-control text-center py-2 cart-qty-input" value="1" readonly>
                <button class="btn btn-outline-secondary" onclick="adjustQtyInput(1)">+</button>
              </div>
              <button class="btn btn-premium flex-grow-1 py-3" onclick="handleAddToCartClick()"><i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart</button>
              <button class="btn btn-gold py-3 px-4" onclick="handleBuyNowClick()">Buy Now</button>
              <button class="btn btn-premium-outline py-3 px-3" onclick="addToWishlist(${currentProduct.id})" title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>

            <hr>

            <!-- Specifications -->
            <div class="row g-2 small text-muted">
              <div class="col-4"><strong>SKU:</strong></div>
              <div class="col-8">${currentProduct.sku}</div>
              <div class="col-4"><strong>Category:</strong></div>
              <div class="col-8">${currentProduct.category}</div>
              <div class="col-4"><strong>Tags:</strong></div>
              <div class="col-8">${currentProduct.tags.join(', ')}</div>
            </div>
          </div>
        </div>

        <!-- Reviews & Description Tabs -->
        <div class="row mt-5">
          <div class="col-12">
            <ul class="nav nav-tabs border-bottom mb-4" id="detailsTab" role="tablist">
              <li class="nav-item">
                <button class="nav-link active font-headings fw-bold border-0 text-uppercase tracking-wider" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button">Description</button>
              </li>
              <li class="nav-item">
                <button class="nav-link font-headings fw-bold border-0 text-uppercase tracking-wider" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button">Reviews (${productReviews.length})</button>
              </li>
            </ul>
            
            <div class="tab-content" id="detailsTabContent">
              <div class="tab-pane fade show active" id="desc-pane" role="tabpanel">
                <h5 class="fw-bold font-headings mb-3">About The Fragrance</h5>
                <p class="text-muted small">${currentProduct.description}</p>
                <p class="text-muted small">All Aroma Essence blends are masterfully macerated using cold-press formulation methods to capture organic compounds at full concentration. Spray on hot spots: inner wrists, base of the throat, behind ear lobes, and inner elbows.</p>
              </div>
              <div class="tab-pane fade" id="reviews-pane" role="tabpanel">
                <div class="row g-4">
                  <div class="col-md-7">
                    <h5 class="fw-bold font-headings mb-4">Customer Opinions</h5>
                    ${reviewsListHTML}
                  </div>
                  <div class="col-md-5 bg-white p-4 border rounded shadow-sm">
                    <h5 class="fw-bold font-headings mb-3">Write a Review</h5>
                    <form onsubmit="handleReviewSubmit(event)">
                      <div class="mb-3">
                        <label class="form-label small">Your Rating</label>
                        <select id="review-rating" class="form-select" required>
                          <option value="5">5 Stars (Excellent)</option>
                          <option value="4">4 Stars (Good)</option>
                          <option value="3">3 Stars (Average)</option>
                          <option value="2">2 Stars (Poor)</option>
                          <option value="1">1 Star (Terrible)</option>
                        </select>
                      </div>
                      <div class="mb-3">
                        <label class="form-label small">Your Name</label>
                        <input type="text" id="review-name" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label small">Email Address</label>
                        <input type="email" id="review-email" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label small">Review Comments</label>
                        <textarea id="review-comments" class="form-control" rows="4" required></textarea>
                      </div>
                      <button class="btn btn-premium w-100 py-2" type="submit">Submit Review</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;

      renderRelatedProducts();
    }

    function swapDetailImage(src, element) {
      document.getElementById("primary-detail-image").src = src;
      document.querySelectorAll(".thumbnail-selector").forEach(el => el.classList.remove("border-dark"));
      element.classList.add("border-dark");
    }

    function zoomImage(event) {
      const container = event.currentTarget;
      const img = container.querySelector("img");
      const rect = container.getBoundingClientRect();
      const x = event.clientX - rect.left;
      const y = event.clientY - rect.top;
      
      const xPercent = (x / rect.width) * 100;
      const yPercent = (y / rect.height) * 100;
      
      img.style.transformOrigin = `${xPercent}% ${yPercent}%`;
      img.style.transform = "scale(2.0)";
    }

    function resetZoomImage() {
      const img = document.getElementById("primary-detail-image");
      img.style.transform = "scale(1.0)";
      img.style.transformOrigin = "center center";
    }

    function adjustQtyInput(amount) {
      const input = document.getElementById("detail-qty-input");
      let val = parseInt(input.value) + amount;
      if (val < 1) val = 1;
      if (currentProduct && val > currentProduct.stock) {
        showToast(`Only ${currentProduct.stock} units are currently available.`, "warning");
        val = currentProduct.stock;
      }
      input.value = val;
    }

    function handleAddToCartClick() {
      const input = document.getElementById("detail-qty-input");
      const qty = parseInt(input.value);
      addToCart(currentProduct.id, qty);
    }

    function handleBuyNowClick() {
      const input = document.getElementById("detail-qty-input");
      const qty = parseInt(input.value);
      addToCart(currentProduct.id, qty, false);
      window.location.href = "cart.html";
    }

    function renderRelatedProducts() {
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const list = document.getElementById("related-products-list");
      if (!list) return;

      const related = products.filter(p => p.id !== currentProduct.id && p.category === currentProduct.category && p.status === 'active').slice(0, 4);

      let html = "";
      if (related.length === 0) {
        list.innerHTML = `<div class="col-12 text-muted small">No other fragrances matches this category right now.</div>`;
        return;
      }

      related.forEach(p => {
        const itemPrice = p.salePrice ? p.salePrice : p.price;
        const discountBadge = p.salePrice ? `<span class="product-badge badge-sale">Sale</span>` : "";
        const priceHTML = p.salePrice ? `
          <span class="text-danger fw-bold">${formatPrice(p.salePrice)}</span>
          <span class="text-decoration-line-through text-muted small ms-2">${formatPrice(p.price)}</span>
        ` : `<span class="text-gold fw-bold">${formatPrice(p.price)}</span>`;

        html += `
          <div class="col-md-3 col-sm-6 mb-4">
            <div class="card product-card">
              <div class="product-image-container">
                ${discountBadge}
                <img src="${p.images[0]}" alt="${p.name}" class="product-image">
                <div class="card-actions">
                  <a href="javascript:void(0)" onclick="addToCart(${p.id})" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping"></i></a>
                  <a href="product-details.html?id=${p.id}" class="action-btn" title="View Details"><i class="fa-regular fa-eye"></i></a>
                </div>
              </div>
              <div class="card-body p-3 text-center">
                <small class="text-muted d-block uppercase tracking-wider mb-1" style="font-size:0.75rem;">${p.brand}</small>
                <h6 class="mb-1 font-headings fw-bold"><a href="product-details.html?id=${p.id}" class="text-dark">${p.name}</a></h6>
                ${priceHTML}
              </div>
            </div>
          </div>
        `;
      });
      list.innerHTML = html;
    }

    function handleReviewSubmit(event) {
      event.preventDefault();
      const rating = parseInt(document.getElementById("review-rating").value);
      const name = document.getElementById("review-name").value.trim();
      const email = document.getElementById("review-email").value.trim();
      const comment = document.getElementById("review-comments").value.trim();

      const reviews = JSON.parse(localStorage.getItem("aroma_reviews")) || [];
      const newReview = {
        id: reviews.length > 0 ? Math.max(...reviews.map(r => r.id)) + 1 : 1,
        productId: currentProduct.id,
        productName: currentProduct.name,
        customerName: name,
        customerEmail: email,
        rating: rating,
        comment: comment,
        status: "pending", // require admin approval!
        date: new Date().toISOString().split('T')[0],
        reply: ""
      };

      reviews.push(newReview);
      localStorage.setItem("aroma_reviews", JSON.stringify(reviews));

      // Append Notification for Admin
      const notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
      notifs.unshift({
        id: Date.now(),
        message: `New review submitted by ${name} for ${currentProduct.name}`,
        time: "Just now",
        read: false,
        type: "review"
      });
      localStorage.setItem("aroma_notifications", JSON.stringify(notifs));

      showToast("Thank you! Your review has been submitted and is awaiting administrator approval.", "success");
      event.target.reset();
    }
  </script>
@endsection
