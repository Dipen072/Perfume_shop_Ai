@extends('website.layout.structure')

@section('title', 'Aroma Essence - Discover Your Signature Fragrance')
@section('meta_description', 'Discover premium luxury perfumes at Aroma Essence. Browse our curated scents, new arrivals, and best sellers.')

@section('content')
  <!-- Hero Carousel Banner -->
  <section class="hero-slider">
    <div id="heroCarousel" class="carousel slide carousel-fade hero-slider-container" data-bs-ride="carousel" data-bs-interval="6000">
      <div class="carousel-inner h-100">
        <!-- Slide 1 -->
        <div class="carousel-item active h-100">
          <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=1920&q=80');">
            <div class="hero-overlay"></div>
            <div class="container h-100 d-flex align-items-center">
              <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                <span class="hero-subtitle">Bespoke Fragrances</span>
                <h1 class="hero-title fw-bold">Oud Noir Royal</h1>
                <p class="lead text-white-50 mb-4">An intense, premium blend of Cambodian Oud, warm incense, and dark patchouli. Crafted for the extraordinary.</p>
                <a href="product-details.html?id=1" class="btn btn-gold px-4 py-3">Explore Scent</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item h-100">
          <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=1920&q=80');">
            <div class="hero-overlay"></div>
            <div class="container h-100 d-flex align-items-center">
              <div class="hero-content">
                <span class="hero-subtitle">The Fresh Collection</span>
                <h1 class="hero-title fw-bold">Bleu Intense</h1>
                <p class="lead text-white-50 mb-4">A fresh woody fragrance that contrasts crisp citrus accents with dry cedar notes for a clean, seductive finish.</p>
                <a href="product-details.html?id=2" class="btn btn-premium px-4 py-3">Shop Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- Featured Categories Section -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-gold fw-bold text-uppercase tracking-wider small">Curated Collections</span>
        <h2 class="font-headings fw-bold mt-1">Shop by Category</h2>
        <div class="mx-auto" style="width: 50px; height: 3px; background-color: var(--gold-color);"></div>
      </div>
      
      <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
        <!-- Cat 1 -->
        <div class="col-md-6 col-lg-3">
          <div class="category-box" style="background-image: url('https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80');">
            <div class="category-box-overlay"></div>
            <div class="category-content w-100">
              <h5 class="font-headings fw-bold mb-1">Oud & Woody</h5>
              <a href="shop.html?category=Oud%20%26%20Woody" class="text-gold small text-decoration-none text-uppercase tracking-wider">Discover <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <!-- Cat 2 -->
        <div class="col-md-6 col-lg-3">
          <div class="category-box" style="background-image: url('https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80');">
            <div class="category-box-overlay"></div>
            <div class="category-content w-100">
              <h5 class="font-headings fw-bold mb-1">Floral & Sweet</h5>
              <a href="shop.html?category=Floral%20%26%20Sweet" class="text-gold small text-decoration-none text-uppercase tracking-wider">Discover <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <!-- Cat 3 -->
        <div class="col-md-6 col-lg-3">
          <div class="category-box" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80');">
            <div class="category-box-overlay"></div>
            <div class="category-content w-100">
              <h5 class="font-headings fw-bold mb-1">Fresh & Citrus</h5>
              <a href="shop.html?category=Fresh%20%26%20Citrus" class="text-gold small text-decoration-none text-uppercase tracking-wider">Discover <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <!-- Cat 4 -->
        <div class="col-md-6 col-lg-3">
          <div class="category-box" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=600&q=80');">
            <div class="category-box-overlay"></div>
            <div class="category-content w-100">
              <h5 class="font-headings fw-bold mb-1">Oriental & Spicy</h5>
              <a href="shop.html?category=Oriental%20%26%20Spicy" class="text-gold small text-decoration-none text-uppercase tracking-wider">Discover <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Luxury Banner Flash Sale -->
  <section class="py-5 bg-navy text-white text-center position-relative overflow-hidden">
    <div class="container py-4 position-relative z-3">
      <div class="row align-items-center justify-content-center">
        <div class="col-lg-8" data-aos="zoom-in">
          <span class="text-gold fw-bold text-uppercase tracking-widest small mb-2 d-block">Exclusive Flash Sale</span>
          <h2 class="fs-1 font-headings fw-bold mb-3">Midnight Essence Offer</h2>
          <p class="text-white-50 mb-4">Get an extra 10% Off on all purchases over ₹3,999. Ends soon! Use code: <strong>WELCOME10</strong> at the checkout summary.</p>
          
          <div class="d-flex justify-content-center gap-3 mb-4">
            <div class="bg-white text-dark p-3 rounded shadow-sm text-center" style="width: 75px;">
              <h4 class="mb-0 fw-bold font-headings" id="timer-hours">02</h4>
              <span class="text-xs text-muted uppercase">Hrs</span>
            </div>
            <div class="bg-white text-dark p-3 rounded shadow-sm text-center" style="width: 75px;">
              <h4 class="mb-0 fw-bold font-headings" id="timer-minutes">48</h4>
              <span class="text-xs text-muted uppercase">Min</span>
            </div>
            <div class="bg-white text-dark p-3 rounded shadow-sm text-center" style="width: 75px;">
              <h4 class="mb-0 fw-bold font-headings" id="timer-seconds">56</h4>
              <span class="text-xs text-muted uppercase">Sec</span>
            </div>
          </div>

          <a href="shop.html" class="btn btn-gold px-4 py-2">Shop The Sale</a>
        </div>
      </div>
    </div>
  </section>
 
  <!-- Featured Products & Collections Section -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-up">
        <div>
          <span class="text-gold fw-bold text-uppercase tracking-wider small">Must Have Scents</span>
          <h2 class="font-headings fw-bold mt-1">Our Best Sellers</h2>
        </div>
        <a href="shop.html" class="text-decoration-none fw-bold text-dark border-bottom border-dark pb-1">View All Products <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>
 
      <!-- Skeleton loading mockup simulator -->
      <div class="row g-4 skeleton-loader-placeholder">
        <div class="col-md-3 col-sm-6">
          <div class="skeleton-card skeleton-loading">
            <div class="skeleton-img skeleton-loading"></div>
            <div class="skeleton-title skeleton-loading"></div>
            <div class="skeleton-price skeleton-loading"></div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="skeleton-card skeleton-loading">
            <div class="skeleton-img skeleton-loading"></div>
            <div class="skeleton-title skeleton-loading"></div>
            <div class="skeleton-price skeleton-loading"></div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="skeleton-card skeleton-loading">
            <div class="skeleton-img skeleton-loading"></div>
            <div class="skeleton-title skeleton-loading"></div>
            <div class="skeleton-price skeleton-loading"></div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="skeleton-card skeleton-loading">
            <div class="skeleton-img skeleton-loading"></div>
            <div class="skeleton-title skeleton-loading"></div>
            <div class="skeleton-price skeleton-loading"></div>
          </div>
        </div>
      </div>
 
      <!-- Real Loaded products container -->
      <div class="row g-4 skeleton-loader-content d-none" id="homepage-products-list">
        <!-- Populated dynamically via JS -->
      </div>
    </div>
  </section>
 
  <!-- Customer Testimonial Reviews Section -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="text-gold fw-bold text-uppercase tracking-wider small">Testimonials</span>
        <h2 class="font-headings fw-bold mt-1">Customer Reviews</h2>
        <div class="mx-auto" style="width: 50px; height: 3px; background-color: var(--gold-color);"></div>
      </div>
 
      <div class="row g-4" data-aos="fade-up">
        <div class="col-md-4">
          <div class="review-card">
            <i class="fa-solid fa-quote-right quote-icon"></i>
            <div class="rating-stars mb-2">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-muted small mb-3">"Oud Noir Royal is simply majestic. It draws compliments wherever I go. Exceptional longevity and packaging."</p>
            <h6 class="mb-0 fw-bold font-headings">Alex M. <span class="text-xs text-muted fw-normal d-block">Verified Purchaser</span></h6>
          </div>
        </div>
        <div class="col-md-4">
          <div class="review-card">
            <i class="fa-solid fa-quote-right quote-icon"></i>
            <div class="rating-stars mb-2">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
            </div>
            <p class="text-muted small mb-3">"Aventus Luxury is worth every single penny. It has a beautiful pineapple and birch smoky dry down. Will buy again!"</p>
            <h6 class="mb-0 fw-bold font-headings">Sophia M. <span class="text-xs text-muted fw-normal d-block">Verified Purchaser</span></h6>
          </div>
        </div>
        <div class="col-md-4">
          <div class="review-card">
            <i class="fa-solid fa-quote-right quote-icon"></i>
            <div class="rating-stars mb-2">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-muted small mb-3">"Rose de Minuit is a dark sweet gem. It smells expensive and mysterious. Aroma Essence boutique has excellent customer service."</p>
            <h6 class="mb-0 fw-bold font-headings">Elena V. <span class="text-xs text-muted fw-normal d-block">Verified Purchaser</span></h6>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <!-- Inline Home Render Helper script -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderHomepageProducts();
      setupTimerCountdown();
    });
 
    function renderHomepageProducts() {
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const container = document.getElementById("homepage-products-list");
      
      if (!container) return;
      
      let html = "";
      // Show first 4 active items
      const activeProducts = products.filter(p => p.status === 'active').slice(0, 4);
      
      activeProducts.forEach(p => {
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
      });
      container.innerHTML = html;
    }

    function setupTimerCountdown() {
      let hours = 2;
      let minutes = 48;
      let seconds = 56;
      
      const hrEl = document.getElementById("timer-hours");
      const minEl = document.getElementById("timer-minutes");
      const secEl = document.getElementById("timer-seconds");

      const timer = setInterval(() => {
        seconds--;
        if (seconds < 0) {
          seconds = 59;
          minutes--;
          if (minutes < 0) {
            minutes = 59;
            hours--;
            if (hours < 0) {
              clearInterval(timer);
              return;
            }
          }
        }
        if (hrEl) hrEl.innerText = String(hours).padStart(2, '0');
        if (minEl) minEl.innerText = String(minutes).padStart(2, '0');
        if (secEl) secEl.innerText = String(seconds).padStart(2, '0');
      }, 1000);
    }
  </script>
@endsection
