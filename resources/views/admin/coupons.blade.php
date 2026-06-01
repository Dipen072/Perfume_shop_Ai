<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Coupons - Aroma Essence</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/dark-mode.css">
</head>
<body class="admin-body">

  <div id="admin-sidebar" class="admin-sidebar"></div>

  <div class="admin-wrapper">
    <div id="admin-header" class="admin-header"></div>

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
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script src="../assets/js/products.js"></script>
  <script src="../assets/js/app.js"></script>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
