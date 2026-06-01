@extends('website.layout.structure')

@section('title', 'Fragrance Houses - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Our Fragrance Houses</h3>
          <span class="text-xs text-muted">Browse luxurious perfumes filtered by international fashion brands</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Brands</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Brands directory listing -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4" id="brands-list-container">
        <!-- Dynamically populated via JS -->
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderBrands();
      if (typeof AOS !== "undefined") {
        AOS.init({ once: true });
      }
    });

    function renderBrands() {
      const brands = JSON.parse(localStorage.getItem("aroma_brands")) || [];
      const container = document.getElementById("brands-list-container");
      
      if (!container) return;

      let html = "";
      brands.forEach(b => {
        html += `
          <div class="col-md-4 col-sm-6 mb-4">
            <div class="card border rounded-0 text-center p-4 h-100 shadow-sm" data-aos="fade-up">
              <div class="p-3 bg-light border mb-3 d-flex align-items-center justify-content-center" style="height:100px;">
                <h4 class="font-headings fw-bold mb-0 text-gold">${b.name}</h4>
              </div>
              <p class="small text-muted mb-4">Exquisite and unique collection created by the prestigious house of ${b.name}.</p>
              <a href="shop.html?brand=${encodeURIComponent(b.name)}" class="btn btn-premium w-100 py-2">Explore Boutique</a>
            </div>
          </div>
        `;
      });
      container.innerHTML = html;
    }
  </script>
@endsection
