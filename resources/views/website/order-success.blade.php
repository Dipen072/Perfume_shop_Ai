@extends('website.layout.structure')

@section('title', 'Order Confirmed - Aroma Essence')

@section('content')
  <!-- Confirmation Screen -->
  <section class="py-5 text-center">
    <div class="container py-5" data-aos="zoom-in">
      <div class="mb-4">
        <i class="fa-solid fa-circle-check text-success" style="font-size: 5rem;"></i>
      </div>
      <h1 class="font-headings fw-bold mb-2">Order Confirmed!</h1>
      <p class="text-muted mb-4">Thank you for your purchase. We are preparing to formulate and pack your signature scent.</p>
      
      <!-- Order details box -->
      <div class="row justify-content-center mb-5">
        <div class="col-md-6 border p-4 bg-white shadow-sm">
          <div class="row mb-2">
            <div class="col-6 text-start text-muted small">Order ID:</div>
            <div class="col-6 text-end fw-bold text-gold" id="success-order-id">#AE-2026-XXXX</div>
          </div>
          <div class="row mb-2">
            <div class="col-6 text-start text-muted small">Status:</div>
            <div class="col-6 text-end text-success fw-bold">Pending Approval</div>
          </div>
          <div class="row">
            <div class="col-6 text-start text-muted small">Estimated Delivery:</div>
            <div class="col-6 text-end text-dark fw-bold">3 - 5 Business Days</div>
          </div>
        </div>
      </div>

      <!-- Tracking steps preview -->
      <div class="row justify-content-center mb-5">
        <div class="col-md-8">
          <div class="row">
            <div class="col-4">
              <div class="p-2 border-bottom border-success border-3 mb-2">
                <i class="fa-solid fa-cart-shopping text-success fs-5"></i>
              </div>
              <strong class="d-block small">Placed</strong>
            </div>
            <div class="col-4">
              <div class="p-2 border-bottom border-secondary border-3 mb-2 opacity-50">
                <i class="fa-solid fa-truck-ramp-box fs-5"></i>
              </div>
              <strong class="d-block small text-muted">Shipped</strong>
            </div>
            <div class="col-4">
              <div class="p-2 border-bottom border-secondary border-3 mb-2 opacity-50">
                <i class="fa-solid fa-house-chimney fs-5"></i>
              </div>
              <strong class="d-block small text-muted">Delivered</strong>
            </div>
          </div>
        </div>
      </div>

      <div>
        <a href="shop.html" class="btn btn-premium px-4 py-2 me-3">Continue Shopping</a>
        <a href="admin/dashboard.html" class="btn btn-premium-outline px-4 py-2"><i class="fa-solid fa-shield-halved me-2"></i>Go to Admin Panel</a>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const orderId = sessionStorage.getItem("last_placed_order_id") || "AE-2026-9481";
      document.getElementById("success-order-id").innerText = orderId;
    });
  </script>
@endsection
