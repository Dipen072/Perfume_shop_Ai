@extends('admin.layout.structure')

@section('title', 'Manage Coupons - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <div class="row g-4">
        <!-- Add Coupon Form -->
        <div class="col-lg-4">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Create Coupon</h6>
            </div>
            <div class="admin-card-body">
              <form onsubmit="handleCreateCoupon(event)">
                <div class="mb-3">
                  <label class="form-label small">Coupon Code *</label>
                  <input type="text" id="coupon-new-code" class="form-control rounded-0" placeholder="e.g. FLASH25" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Discount Value ($ or %) *</label>
                  <input type="number" id="coupon-new-value" class="form-control rounded-0" placeholder="e.g. 25" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Type</label>
                  <select id="coupon-new-type" class="form-select rounded-0">
                    <option value="percent">Percentage (%)</option>
                    <option value="fixed">Fixed Amount ($)</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Expiry Date *</label>
                  <input type="date" id="coupon-new-expiry" class="form-control rounded-0" required>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-2">Create Coupon</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Coupons Table -->
        <div class="col-lg-8">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Active Campaigns</h6>
            </div>
            <div class="table-responsive">
              <table class="table table-align-middle">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <td class="d-none">Needed to establish schema validation</td>
                <tbody id="admin-coupons-table-body">
                  <!-- Rendered via admin.js -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
