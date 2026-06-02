@extends('website.layout.structure')

@section('title', 'Fragrance Details - Aroma Essence')

@section('content')
  <!-- Main Product Detail -->
  <section class="py-5">
    <div class="container" id="product-detail-container">
        <div class="row g-5">
          <!-- Images Column -->
          <div class="col-lg-6">
            <div class="product-zoom-container mb-3" onmousemove="zoomImage(event)" onmouseleave="resetZoomImage()">
              <img id="primary-detail-image" src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/img/placeholder.jpg') }}" alt="{{ $product->name }}" class="img-fluid w-100" style="object-fit: cover;">
            </div>
          </div>
          
          <!-- Text/Details Column -->
          <div class="col-lg-6">
            <span class="text-gold fw-bold text-uppercase tracking-wider small d-block mb-1">Aroma Essence</span>
            <h1 class="font-headings fw-bold mb-2">{{ $product->name }}</h1>
            
            <div class="d-flex align-items-center gap-2 mb-3">
              <div class="rating-stars">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <span class="small text-muted">(0 Customer Reviews)</span>
            </div>

            <div class="mb-3">
                @if($product->discount_price)
                  <span class="text-danger fs-3 fw-bold">₹{{ number_format($product->discount_price, 2) }}</span>
                  <span class="text-decoration-line-through text-muted fs-5 ms-3">₹{{ number_format($product->price, 2) }}</span>
                @else
                  <span class="text-gold fs-3 fw-bold">₹{{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            
            <p class="text-muted small mb-4">{{ $product->description }}</p>
            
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
                    <span class="text-xs text-muted">Citrus, Bergamot</span>
                  </div>
                </div>
                <div class="col-4">
                  <div class="fragrance-note-badge">
                    <i class="fa-solid fa-heart note-icon"></i>
                    <strong class="d-block small">Heart Notes</strong>
                    <span class="text-xs text-muted">Rose, Jasmine</span>
                  </div>
                </div>
                <div class="col-4">
                  <div class="fragrance-note-badge">
                    <i class="fa-solid fa-anchor note-icon"></i>
                    <strong class="d-block small">Base Notes</strong>
                    <span class="text-xs text-muted">Oud, Musk, Amber</span>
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
              <button class="btn btn-premium flex-grow-1 py-3"><i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart</button>
              <button class="btn btn-gold py-3 px-4">Buy Now</button>
              <button class="btn btn-premium-outline py-3 px-3" title="Wishlist"><i class="fa-regular fa-heart"></i></button>
            </div>

            <hr>

            <!-- Specifications -->
            <div class="row g-2 small text-muted">
              <div class="col-4"><strong>SKU:</strong></div>
              <div class="col-8">{{ $product->slug }}</div>
              <div class="col-4"><strong>Category:</strong></div>
              <div class="col-8">{{ $product->category->name ?? 'N/A' }}</div>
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
                <button class="nav-link font-headings fw-bold border-0 text-uppercase tracking-wider" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button">Reviews (0)</button>
              </li>
            </ul>
            
            <div class="tab-content" id="detailsTabContent">
              <div class="tab-pane fade show active" id="desc-pane" role="tabpanel">
                <h5 class="fw-bold font-headings mb-3">About The Fragrance</h5>
                <p class="text-muted small">{{ $product->description }}</p>
                <p class="text-muted small">All Aroma Essence blends are masterfully macerated using cold-press formulation methods to capture organic compounds at full concentration. Spray on hot spots: inner wrists, base of the throat, behind ear lobes, and inner elbows.</p>
              </div>
              <div class="tab-pane fade" id="reviews-pane" role="tabpanel">
                <div class="row g-4">
                  <div class="col-md-7">
                    <h5 class="fw-bold font-headings mb-4">Customer Opinions</h5>
                    <p class="text-muted small">No approved reviews for this fragrance yet. Be the first to leave a review!</p>
                  </div>
                  <div class="col-md-5 bg-white p-4 border rounded shadow-sm">
                    <h5 class="fw-bold font-headings mb-3">Write a Review</h5>
                    <form>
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
    </div>
  </section>

  <!-- Related Products Section -->
  <section class="py-5 border-top">
    <div class="container">
      <h4 class="font-headings fw-bold mb-4">Related Fragrances</h4>
      <div class="row g-4" id="related-products-list">
        @forelse($relatedProducts as $rp)
          <div class="col-md-3 col-sm-6 mb-4">
            <div class="card product-card">
              <div class="product-image-container">
                @if($rp->discount_price)
                  <span class="product-badge badge-sale">Sale</span>
                @endif
                <img src="{{ $rp->image ? asset('storage/'.$rp->image) : asset('assets/img/placeholder.jpg') }}" alt="{{ $rp->name }}" class="product-image" style="height: 250px; object-fit: cover;">
                <div class="card-actions">
                  <a href="javascript:void(0)" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping"></i></a>
                  <a href="{{ route('product.details', $rp->slug) }}" class="action-btn" title="View Details"><i class="fa-regular fa-eye"></i></a>
                </div>
              </div>
              <div class="card-body p-3 text-center">
                <small class="text-muted d-block uppercase tracking-wider mb-1" style="font-size:0.75rem;">Aroma Essence</small>
                <h6 class="mb-1 font-headings fw-bold"><a href="{{ route('product.details', $rp->slug) }}" class="text-dark">{{ $rp->name }}</a></h6>
                @if($rp->discount_price)
                  <span class="text-danger fw-bold">₹{{ number_format($rp->discount_price, 2) }}</span>
                  <span class="text-decoration-line-through text-muted small ms-2">₹{{ number_format($rp->price, 2) }}</span>
                @else
                  <span class="text-gold fw-bold">₹{{ number_format($rp->price, 2) }}</span>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-muted small">No other fragrances matches this category right now.</div>
        @endforelse
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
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
      input.value = val;
    }
  </script>
@endsection
