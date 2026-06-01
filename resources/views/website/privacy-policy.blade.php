@extends('website.layout.structure')

@section('title', 'Privacy Policy - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Privacy Policy</h3>
          <span class="text-xs text-muted">Learn how we collect, store, and protect your personal information</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Content -->
  <section class="pb-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-muted small" data-aos="fade-up">
          <h5 class="fw-bold text-dark font-headings mb-3">1. Information Collection</h5>
          <p>We collect personal information such as names, email addresses, shipping coordinates, and phone numbers when you place orders, register accounts, or subscribe to newsletter letters.</p>
          
          <h5 class="fw-bold text-dark font-headings mt-4 mb-3">2. Data Utilization</h5>
          <p>Your details are primarily used to finalize secure checkouts, deliver orders, send notification updates, and provide support responses.</p>
          
          <h5 class="fw-bold text-dark font-headings mt-4 mb-3">3. Protection Standards</h5>
          <p>We implement sophisticated security layers (including SSL encryptions) to safeguard your financial details. We do not sell nor rent your credentials to any third-party marketing brokers.</p>
        </div>
      </div>
    </div>
  </section>
@endsection
