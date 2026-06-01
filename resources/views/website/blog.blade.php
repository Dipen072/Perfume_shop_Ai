@extends('website.layout.structure')

@section('title', 'Aroma Blog - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Aroma Blog</h3>
          <span class="text-xs text-muted">Read expert scent formulation tips, trends, and history</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Blog</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Blog Listing -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4" id="blog-listing-container">
        <!-- Dynamically populated via JS -->
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderBlogListing();
      if (typeof AOS !== "undefined") {
        AOS.init({ once: true });
      }
    });

    function renderBlogListing() {
      const blogs = JSON.parse(localStorage.getItem("aroma_blogs")) || [];
      const container = document.getElementById("blog-listing-container");
      
      if (!container) return;

      if (blogs.length === 0) {
        container.innerHTML = `<div class="col-12 text-center text-muted">No blog articles published yet. Check back soon!</div>`;
        return;
      }

      let html = "";
      blogs.forEach(b => {
        html += `
          <div class="col-md-6">
            <div class="card border rounded-0 overflow-hidden mb-4 shadow-sm blog-card" data-aos="fade-up">
              <div class="position-relative" style="height:300px; overflow:hidden;">
                <img src="${b.image}" alt="${b.title}" class="w-100 h-100 img-hover-zoom" style="object-fit: cover;">
                <span class="position-absolute bg-gold text-dark font-headings text-xs fw-bold px-3 py-1 text-uppercase" style="top: 15px; left: 15px;">${b.category}</span>
              </div>
              <div class="card-body p-4">
                <div class="text-xs text-muted mb-2"><i class="fa-regular fa-calendar-days me-1"></i> ${b.date} &middot; By ${b.author}</div>
                <h4 class="font-headings fw-bold mb-3"><a href="blog-details.html?id=${b.id}" class="text-dark">${b.title}</a></h4>
                <p class="text-xs text-muted mb-4">${b.summary}</p>
                <a href="blog-details.html?id=${b.id}" class="btn btn-premium-outline py-2 px-3">Read Article</a>
              </div>
            </div>
          </div>
        `;
      });
      container.innerHTML = html;
    }
  </script>
@endsection
