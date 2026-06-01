@extends('website.layout.structure')

@section('title', 'Fragrance Collections - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Our Fragrance Families</h3>
          <span class="text-xs text-muted">Explore collections segmented by premium olfactory groups</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Categories</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Grid -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4" id="categories-list-container">
        <!-- Dynamically populated via JS -->
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderCategories();
      if (typeof AOS !== "undefined") {
        AOS.init({ once: true });
      }
    });

    function renderCategories() {
      const categories = JSON.parse(localStorage.getItem("aroma_categories")) || [];
      const container = document.getElementById("categories-list-container");
      
      if (!container) return;

      let html = "";
      categories.forEach(c => {
        html += `
          <div class="col-md-6 col-lg-3">
            <div class="card border rounded-0 overflow-hidden h-100 shadow-sm" data-aos="fade-up">
              <div class="position-relative" style="height: 250px; overflow: hidden;">
                <img src="${c.image}" alt="${c.name}" class="w-100 h-100" style="object-fit: cover;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
              </div>
              <div class="card-body p-4 text-center">
                <h5 class="font-headings fw-bold mb-2">${c.name}</h5>
                <p class="text-xs text-muted mb-3">${c.description}</p>
                <a href="shop.html?category=${encodeURIComponent(c.name)}" class="btn btn-premium-outline py-2 w-100">Explore</a>
              </div>
            </div>
          </div>
        `;
      });
      container.innerHTML = html;
    }
  </script>
@endsection
