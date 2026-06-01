@extends('website.layout.structure')

@section('title', 'New Arrivals - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">New Fragrance Releases</h3>
          <span class="text-xs text-muted">Stay ahead of the trend with our latest olfactory creations</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">New Arrivals</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Arrivals Catalog Items Grid -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4" id="arrivals-container">
        <!-- Dynamically populated via JS -->
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderArrivals();
    });

    function renderArrivals() {
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const container = document.getElementById("arrivals-container");
      
      if (!container) return;

      const arrivals = products.filter(p => p.newArrival && p.status === 'active');

      if (arrivals.length === 0) {
        container.innerHTML = `<div class="col-12 text-center py-5 text-muted">No new arrivals found. Check back later!</div>`;
        return;
      }

      let html = "";
      arrivals.forEach(p => {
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
                  <a href="javascript:void(0)" onclick="addToWishlist(${p.id})" class="action-btn" title="Add to Wishlist"><i class="fa-regular fa-heart"></i></a>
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
      container.innerHTML = html;
    }
  </script>
@endsection
