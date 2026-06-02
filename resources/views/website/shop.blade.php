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
            @forelse($products as $p)
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="card product-card">
                <div class="product-image-container">
                  @if($p->discount_price)
                    <span class="product-badge badge-sale">Sale</span>
                  @endif
                  <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('assets/img/placeholder.jpg') }}" alt="{{ $p->name }}" class="product-image" style="height: 250px; object-fit: cover;">
                  <div class="card-actions">
                    <a href="javascript:void(0)" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping"></i></a>
                    <a href="javascript:void(0)" class="action-btn" title="Add to Wishlist"><i class="fa-regular fa-heart"></i></a>
                    <a href="{{ route('product.details', $p->slug) }}" class="action-btn" title="View Details"><i class="fa-regular fa-eye"></i></a>
                  </div>
                </div>
                <div class="card-body p-3 text-center d-flex flex-column justify-content-between">
                  <div>
                    <small class="text-muted d-block uppercase tracking-wider mb-1" style="font-size:0.75rem;">Aroma Essence</small>
                    <h6 class="mb-1 font-headings fw-bold"><a href="{{ route('product.details', $p->slug) }}" class="text-dark">{{ $p->name }}</a></h6>
                    <div class="rating-stars mb-2">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                  </div>
                  <div>
                    @if($p->discount_price)
                      <span class="text-danger fw-bold">₹{{ number_format($p->discount_price, 2) }}</span>
                      <span class="text-decoration-line-through text-muted small ms-2">₹{{ number_format($p->price, 2) }}</span>
                    @else
                      <span class="text-gold fw-bold">₹{{ number_format($p->price, 2) }}</span>
                    @endif
                  </div>
                </div>
              </div>
            </div>
            @empty
              <div class="col-12 text-center text-muted py-4">No products found matching your criteria.</div>
            @endforelse
          </div>

          <!-- Pagination -->
          <nav aria-label="Catalog Page Navigation" class="mt-5">
            <div class="d-flex justify-content-center" id="shop-pagination">
              {{ $products->links('pagination::bootstrap-5') }}
            </div>
          </nav>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <!-- Shop Specific Dynamic script logic -->
  <script>
    function toggleMobileFilters() {
      const sidebar = document.querySelector(".filters-sidebar");
      const overlay = document.querySelector(".filters-overlay");
      if (sidebar && overlay) {
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
      }
    }
  </script>
@endsection
