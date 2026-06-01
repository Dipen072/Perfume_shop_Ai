@extends('website.layout.structure')

@section('title', 'Boutique Catalog - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-4">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Shop Fragrances</h3>
          <span class="text-xs text-muted">Explore our curated collection of luxury scent formulations</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Shop</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Shop Catalog -->
  <section class="pb-5">
    <div class="container">
      <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
          <div class="filters-overlay" onclick="toggleMobileFilters()"></div>
          <div class="filters-sidebar p-3 border bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 d-lg-none">
              <h5 class="fw-bold font-headings mb-0">Filters</h5>
              <button class="btn btn-close" onclick="toggleMobileFilters()"></button>
            </div>
            
            <!-- Search bar filter -->
            <div class="filter-section">
              <h6 class="filter-title-sub">Search Catalog</h6>
              <div class="input-group">
                <input type="text" id="filter-search-input" class="form-control rounded-0" placeholder="Keyword..." onkeyup="applyActiveFilters()">
                <span class="input-group-text bg-white border-start-0 rounded-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
              </div>
            </div>

            <!-- Category filter -->
            <div class="filter-section">
              <h6 class="filter-title-sub">Categories</h6>
              <div id="categories-checkboxes">
                <!-- Loaded Dynamically -->
              </div>
            </div>

            <!-- Brand Filter -->
            <div class="filter-section">
              <h6 class="filter-title-sub">Brands</h6>
              <div id="brands-checkboxes">
                <!-- Loaded Dynamically -->
              </div>
            </div>

            <!-- Price Slider Filter -->
            <div class="filter-section">
              <h6 class="filter-title-sub">Price Range (₹)</h6>
              <input type="range" class="form-range" id="priceRangeSlider" min="0" max="400" value="400" oninput="updatePriceValue(this.value)">
              <div class="d-flex justify-content-between mt-2">
                <span class="small">₹0</span>
                <span class="small fw-bold text-gold" id="price-slider-value">Max: ₹33,200</span>
              </div>
            </div>
            
            <!-- Ratings Filter -->
            <div class="filter-section">
              <h6 class="filter-title-sub">Customer Ratings</h6>
              <div class="form-check mb-1">
                <input class="form-check-input filter-rating-check" type="checkbox" value="5" id="rating-5" onchange="applyActiveFilters()">
                <label class="form-check-label text-warning small" for="rating-5">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i> 5.0 Only
                </label>
              </div>
              <div class="form-check mb-1">
                <input class="form-check-input filter-rating-check" type="checkbox" value="4" id="rating-4" onchange="applyActiveFilters()">
                <label class="form-check-label text-warning small" for="rating-4">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i> 4.0 & Up
                </label>
              </div>
            </div>

            <!-- Availability -->
            <div class="filter-section border-bottom-0 pb-0 mb-0">
              <h6 class="filter-title-sub">Availability</h6>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="filter-stock-check" onchange="applyActiveFilters()">
                <label class="form-check-label small" for="filter-stock-check">Exclude Out of Stock</label>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Grid & Lists wrapper -->
        <div class="col-lg-9">
          <!-- Catalog Header controls -->
          <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 border">
            <div>
              <span class="small text-muted" id="results-counter">Showing 0 products</span>
            </div>
            
            <div class="d-flex align-items-center gap-3">
              <!-- View togglers -->
              <div class="btn-group d-none d-sm-flex">
                <button id="grid-view-btn" class="btn btn-outline-secondary active btn-sm" onclick="setViewMode('grid')"><i class="fa-solid fa-grip"></i></button>
                <button id="list-view-btn" class="btn btn-outline-secondary btn-sm" onclick="setViewMode('list')"><i class="fa-solid fa-list"></i></button>
              </div>
              
              <!-- Sort selection -->
              <select id="sort-selector" class="form-select form-select-sm border-secondary" style="width: 180px;" onchange="applyActiveFilters()">
                <option value="featured">Featured</option>
                <option value="price-low">Price: Low to High</option>
                <option value="price-high">Price: High to Low</option>
                <option value="rating">Top Rated</option>
              </select>
              
              <button class="btn btn-premium btn-sm d-lg-none py-2 px-3" onclick="toggleMobileFilters()"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            </div>
          </div>

          <!-- Product Grid/List display -->
          <div class="row g-4" id="shop-products-container">
            <!-- Dynamically populated -->
          </div>

          <!-- Pagination -->
          <nav aria-label="Catalog Page Navigation" class="mt-5">
            <ul class="pagination justify-content-center" id="shop-pagination">
              <!-- Dynamic page links -->
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <!-- Shop Specific Dynamic script logic -->
  <script>
    let viewMode = 'grid';
    let filteredProducts = [];
    let currentPage = 1;
    const itemsPerPage = 6;

    document.addEventListener("DOMContentLoaded", () => {
      loadFilterCheckboxes();
      parseUrlParameters();
      applyActiveFilters();
    });

    function loadFilterCheckboxes() {
      const categories = JSON.parse(localStorage.getItem("aroma_categories")) || [];
      const brands = JSON.parse(localStorage.getItem("aroma_brands")) || [];

      // Render category filters
      const catCheck = document.getElementById("categories-checkboxes");
      if (catCheck) {
        catCheck.innerHTML = categories.map(c => `
          <div class="form-check mb-1">
            <input class="form-check-input filter-category-check" type="checkbox" value="${c.name}" id="cat-${c.id}" onchange="applyActiveFilters()">
            <label class="form-check-label small" for="cat-${c.id}">${c.name}</label>
          </div>
        `).join('');
      }

      // Render brand filters
      const brandCheck = document.getElementById("brands-checkboxes");
      if (brandCheck) {
        brandCheck.innerHTML = brands.map(b => `
          <div class="form-check mb-1">
            <input class="form-check-input filter-brand-check" type="checkbox" value="${b.name}" id="brand-${b.id}" onchange="applyActiveFilters()">
            <label class="form-check-label small" for="brand-${b.id}">${b.name}</label>
          </div>
        `).join('');
      }
    }

    function parseUrlParameters() {
      const params = new URLSearchParams(window.location.search);
      const categoryParam = params.get("category");
      const brandParam = params.get("brand");

      if (categoryParam) {
        const checks = document.querySelectorAll(".filter-category-check");
        checks.forEach(c => {
          if (c.value === categoryParam) c.checked = true;
        });
      }

      if (brandParam) {
        const checks = document.querySelectorAll(".filter-brand-check");
        checks.forEach(c => {
          if (c.value === brandParam) c.checked = true;
        });
      }
    }

    function updatePriceValue(val) {
      document.getElementById("price-slider-value").innerText = `Max: ${formatPrice(val)}`;
      applyActiveFilters();
    }

    function toggleMobileFilters() {
      const sidebar = document.querySelector(".filters-sidebar");
      const overlay = document.querySelector(".filters-overlay");
      if (sidebar && overlay) {
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
      }
    }

    function setViewMode(mode) {
      viewMode = mode;
      document.getElementById("grid-view-btn").classList.toggle("active", mode === 'grid');
      document.getElementById("list-view-btn").classList.toggle("active", mode === 'list');
      renderCatalog();
    }

    function applyActiveFilters() {
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const searchQuery = document.getElementById("filter-search-input").value.trim().toLowerCase();
      
      // Selected Category array
      const selectedCats = Array.from(document.querySelectorAll(".filter-category-check:checked")).map(el => el.value);
      // Selected Brands array
      const selectedBrands = Array.from(document.querySelectorAll(".filter-brand-check:checked")).map(el => el.value);
      // Max price
      const maxPrice = parseFloat(document.getElementById("priceRangeSlider").value);
      // Star rating check
      const ratingChecks = Array.from(document.querySelectorAll(".filter-rating-check:checked")).map(el => parseFloat(el.value));
      // Out of Stock check
      const excludeOutStock = document.getElementById("filter-stock-check").checked;

      // Filter products
      filteredProducts = products.filter(p => {
        if (p.status !== 'active') return false;

        // Search matches
        const matchesSearch = p.name.toLowerCase().includes(searchQuery) || p.description.toLowerCase().includes(searchQuery);
        // Category checks
        const matchesCategory = selectedCats.length === 0 || selectedCats.includes(p.category);
        // Brand checks
        const matchesBrand = selectedBrands.length === 0 || selectedBrands.includes(p.brand);
        // Price checks
        const itemPrice = p.salePrice ? p.salePrice : p.price;
        const matchesPrice = itemPrice <= maxPrice;
        // Rating checks
        const matchesRating = ratingChecks.length === 0 || ratingChecks.some(r => p.rating >= r);
        // Stock checks
        const matchesStock = !excludeOutStock || p.stock > 0;

        return matchesSearch && matchesCategory && matchesBrand && matchesPrice && matchesRating && matchesStock;
      });

      // Sorting operations
      const sortVal = document.getElementById("sort-selector").value;
      if (sortVal === "price-low") {
        filteredProducts.sort((a, b) => (a.salePrice || a.price) - (b.salePrice || b.price));
      } else if (sortVal === "price-high") {
        filteredProducts.sort((a, b) => (b.salePrice || b.price) - (a.salePrice || a.price));
      } else if (sortVal === "rating") {
        filteredProducts.sort((a, b) => b.rating - a.rating);
      } else {
        // Featured
        filteredProducts.sort((a, b) => (b.featured ? 1 : 0) - (a.featured ? 1 : 0));
      }

      currentPage = 1;
      renderCatalog();
    }

    function renderCatalog() {
      const container = document.getElementById("shop-products-container");
      const counter = document.getElementById("results-counter");

      if (!container) return;

      counter.innerText = `Showing ${filteredProducts.length} products`;

      if (filteredProducts.length === 0) {
        container.innerHTML = `
          <div class="col-12 text-center py-5">
            <i class="fa-solid fa-magnifying-glass fs-1 text-muted mb-3"></i>
            <h5>No products found</h5>
            <p class="text-muted small">Try adjusting your filters or search keywords.</p>
          </div>
        `;
        document.getElementById("shop-pagination").innerHTML = "";
        return;
      }

      // Paginated slice
      const startIdx = (currentPage - 1) * itemsPerPage;
      const paginatedProducts = filteredProducts.slice(startIdx, startIdx + itemsPerPage);

      let html = "";
      paginatedProducts.forEach(p => {
        const itemPrice = p.salePrice ? p.salePrice : p.price;
        const discountBadge = p.salePrice ? `<span class="product-badge badge-sale">Sale</span>` : "";
        const priceHTML = p.salePrice ? `
          <span class="text-danger fw-bold">${formatPrice(p.salePrice)}</span>
          <span class="text-decoration-line-through text-muted small ms-2">${formatPrice(p.price)}</span>
        ` : `<span class="text-gold fw-bold">${formatPrice(p.price)}</span>`;

        if (viewMode === 'grid') {
          html += `
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="card product-card">
                <div class="product-image-container">
                  ${discountBadge}
                  <img src="${p.images[0]}" alt="${p.name}" class="product-image">
                  ${p.images[1] ? `<img src="${p.images[1]}" alt="${p.name} Hover" class="product-image-hover">` : ''}
                  <div class="card-actions">
                    <a href="javascript:void(0)" onclick="addToCart(${p.id})" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping"></i></a>
                    <a href="javascript:void(0)" onclick="addToWishlist(${p.id})" class="action-btn" title="Add to Wishlist"><i class="fa-regular fa-heart"></i></a>
                    <a href="product-details.html?id=${p.id}" class="action-btn" title="View Details"><i class="fa-regular fa-eye"></i></a>
                  </div>
                </div>
                <div class="card-body p-3 text-center d-flex flex-column justify-content-between">
                  <div>
                    <small class="text-muted d-block uppercase tracking-wider mb-1" style="font-size:0.75rem;">${p.brand}</small>
                    <h6 class="mb-1 font-headings fw-bold"><a href="product-details.html?id=${p.id}" class="text-dark">${p.name}</a></h6>
                    <div class="rating-stars mb-2">
                      ${'<i class="fa-solid fa-star"></i>'.repeat(Math.round(p.rating))}
                      ${'<i class="fa-regular fa-star"></i>'.repeat(5 - Math.round(p.rating))}
                    </div>
                  </div>
                  <div>
                    ${priceHTML}
                  </div>
                </div>
              </div>
            </div>
          `;
        } else {
          // List View
          html += `
            <div class="col-12 mb-3">
              <div class="card product-card flex-row p-3 align-items-center">
                <img src="${p.images[0]}" alt="${p.name}" class="rounded border me-3" style="width: 140px; height: 140px; object-fit: cover;">
                <div class="flex-grow-1">
                  <small class="text-muted uppercase tracking-wider">${p.brand}</small>
                  <h5 class="font-headings fw-bold mb-1">${p.name}</h5>
                  <div class="rating-stars mb-2">
                    ${'<i class="fa-solid fa-star"></i>'.repeat(Math.round(p.rating))}
                    ${'<i class="fa-regular fa-star"></i>'.repeat(5 - Math.round(p.rating))}
                  </div>
                  <p class="small text-muted mb-2 text-truncate" style="max-width: 500px;">${p.description}</p>
                  <div>${priceHTML}</div>
                </div>
                <div class="d-flex flex-column gap-2 ms-auto">
                  <a href="javascript:void(0)" onclick="addToCart(${p.id})" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-cart-shopping me-1"></i> Add</a>
                  <a href="javascript:void(0)" onclick="addToWishlist(${p.id})" class="btn btn-premium-outline btn-sm py-2 px-3"><i class="fa-regular fa-heart me-1"></i> Wishlist</a>
                  <a href="product-details.html?id=${p.id}" class="btn btn-light btn-sm text-center py-2 px-3 border"><i class="fa-regular fa-eye me-1"></i> View</a>
                </div>
              </div>
            </div>
          `;
        }
      });
      container.innerHTML = html;
      renderPaginationControls();
    }

    function renderPaginationControls() {
      const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
      const container = document.getElementById("shop-pagination");

      if (totalPages <= 1) {
        container.innerHTML = "";
        return;
      }

      let html = `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
          <a class="page-link rounded-0 text-dark" href="javascript:void(0)" onclick="changePage(${currentPage - 1})"><i class="fa-solid fa-angle-left"></i></a>
        </li>
      `;

      for (let i = 1; i <= totalPages; i++) {
        html += `
          <li class="page-item ${currentPage === i ? 'active' : ''}">
            <a class="page-link rounded-0 ${currentPage === i ? 'bg-gold text-dark border-gold' : 'text-dark'}" href="javascript:void(0)" onclick="changePage(${i})">${i}</a>
          </li>
        `;
      }

      html += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
          <a class="page-link rounded-0 text-dark" href="javascript:void(0)" onclick="changePage(${currentPage + 1})"><i class="fa-solid fa-angle-right"></i></a>
        </li>
      `;

      container.innerHTML = html;
    }

    function changePage(pageNum) {
      currentPage = pageNum;
      renderCatalog();
      window.scrollTo({ top: 150, behavior: "smooth" });
    }
  </script>
@endsection
