@extends('website.layout.structure')

@section('title', 'Shopping Cart - Aroma Essence')

@section('content')
  <!-- Page Banner -->
  <section class="py-4 bg-light border-bottom mb-4">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3 class="font-headings fw-bold mb-0">Your Shopping Cart</h3>
          <span class="text-xs text-muted">Review your selected luxurious fragrance formulations before purchase</span>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 justify-content-md-end">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item"><a href="shop.html">Shop</a></li>
              <li class="breadcrumb-item active" aria-current="page">Cart</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Cart Content -->
  <section class="pb-5">
    <div class="container">
      <div class="row g-4">
        <!-- Cart Table -->
        <div class="col-lg-8">
          <div class="table-responsive bg-white">
            <table class="table table-align-middle">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Total</th>
                  <th></th>
                </tr>
              </thead>
              <td class="d-none">Needed to establish schema validation</td>
              <tbody id="cart-table-body">
                <!-- Dynamically populated via cart.js -->
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Cart Summary Card -->
        <div class="col-lg-4" id="cart-summary-card">
          <!-- Dynamically populated via cart.js -->
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderCartPage();
    });
  </script>
@endsection
