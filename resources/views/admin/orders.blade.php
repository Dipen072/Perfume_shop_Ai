@extends('admin.layout.structure')

@section('title', 'Manage Orders - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold font-headings mb-0">Customer Orders</h5>
      </div>

      <!-- Listing -->
      <div class="admin-card">
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <td class="d-none">Needed to establish schema validation</td>
            <tbody id="admin-orders-table-body">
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
