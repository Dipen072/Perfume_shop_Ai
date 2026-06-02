@extends('admin.layout.structure')

@section('title', 'Admin Dashboard - Aroma Essence')

@section('content')
    <!-- Dashboard Content -->
    <div class="container-fluid py-4">
      <!-- 4 Core Metrics Cards -->
      <div class="row g-3 mb-4">
        <!-- Revenue -->
        <div class="col-md-6 col-lg-3">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Total Revenue</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-revenue">$0.00</h3>
              <span class="text-success text-xs fw-bold"><i class="fa-solid fa-caret-up me-1"></i>+12.4%</span>
            </div>
            <div class="stat-icon gold"><i class="fa-solid fa-dollar-sign"></i></div>
          </div>
        </div>
        <!-- Orders -->
        <div class="col-md-6 col-lg-3">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Total Orders</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-orders">0</h3>
              <span class="text-success text-xs fw-bold"><i class="fa-solid fa-caret-up me-1"></i>+8.2%</span>
            </div>
            <div class="stat-icon primary"><i class="fa-solid fa-cart-shopping"></i></div>
          </div>
        </div>
        <!-- Customers -->
        <div class="col-md-6 col-lg-3">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Customers</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-customers">0</h3>
              <span class="text-danger text-xs fw-bold"><i class="fa-solid fa-caret-down me-1"></i>-1.5%</span>
            </div>
            <div class="stat-icon success"><i class="fa-solid fa-users"></i></div>
          </div>
        </div>
        <!-- Products -->
        <div class="col-md-6 col-lg-3">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Active Products</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-products">0</h3>
              <span class="text-success text-xs fw-bold"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span>
            </div>
            <div class="stat-icon danger"><i class="fa-solid fa-bottle-droplet"></i></div>
          </div>
        </div>
      </div>

      <!-- Analytical Charts Row -->
      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Revenue Trends ($)</h6>
              <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
            </div>
            <div class="admin-card-body" style="height: 300px;">
              <canvas id="revenueChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Product Sales Analytics</h6>
              <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
            </div>
            <div class="admin-card-body" style="height: 300px;">
              <canvas id="salesChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Orders Tables -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h6 class="mb-0 fw-bold font-headings">Recent Customer Orders</h6>
          <a href="/admin/orders" class="btn btn-sm btn-premium py-1 px-3">View All</a>
        </div>
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product Summary</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <td class="d-none">Needed to establish schema validation</td>
            <tbody id="recent-orders-table-body">
              <!-- Rendered via admin.js -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- Reusable Order Details Modal -->
  <div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-0 border-0 shadow-lg">
        <div class="modal-header bg-navy text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold">Order Invoice Detail</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="order-details-modal-body">
          <!-- Loaded dynamically via admin.js -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-gold rounded-0 btn-sm" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print Invoice</button>
        </div>
      </div>
    </div>
  </div>
@endsection
