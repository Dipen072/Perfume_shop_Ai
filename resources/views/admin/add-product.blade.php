<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,admin admin/add-product.html admin/analytics.html admin/banners.html admin/blog.html admin/brands.html admin/categories.html admin/coupons.html admin/customers.html admin/dashboard.html admin/edit-product.html admin/login.html admin/notifications.html admin/orders.html admin/products.html admin/profile.html admin/reviews.html admin/roles.html admin/settings.html admin/subscribers.html admin/users.html 404.html initial-scale=1.0">
  <title>Add Product - Aroma Essence</title>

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
      <div class="d-flex align-items-center gap-2 mb-4">
        <a href="products.html" class="btn btn-light"><i class="fa-solid fa-arrow-left"></i></a>
        <h5 class="fw-bold font-headings mb-0">Create New Scent Formulation</h5>
      </div>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Product Details</h6>
            </div>
            <div class="admin-card-body">
              <form onsubmit="handleAddProduct(event)">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small">Product Name *</label>
                    <input type="text" id="add-prod-name" class="form-control rounded-0"
                      placeholder="e.g. Royal Oud Seduction" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">SKU Code *</label>
                    <input type="text" id="add-prod-sku" class="form-control rounded-0" placeholder="e.g. AE-OUD-998"
                      required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Category</label>
                    <select id="add-prod-category" class="form-select rounded-0">
                      <option value="Oud & Woody">Oud & Woody</option>
                      <option value="Floral & Sweet">Floral & Sweet</option>
                      <option value="Fresh & Citrus">Fresh & Citrus</option>
                      <option value="Oriental & Spicy">Oriental & Spicy</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Brand</label>
                    <select id="add-prod-brand" class="form-select rounded-0">
                      <option value="Aroma Essence">Aroma Essence</option>
                      <option value="Chanel">Chanel</option>
                      <option value="Dior">Dior</option>
                      <option value="Creed">Creed</option>
                      <option value="Tom Ford">Tom Ford</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Retail Price ($) *</label>
                    <input type="number" step="0.01" id="add-prod-price" class="form-control rounded-0"
                      placeholder="100.00" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Sale Price ($)</label>
                    <input type="number" step="0.01" id="add-prod-sale-price" class="form-control rounded-0"
                      placeholder="80.00">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Stock Volume *</label>
                    <input type="number" id="add-prod-stock" class="form-control rounded-0" placeholder="50" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label small">Olfactory Notes pyrmaid</label>
                    <div class="row g-2">
                      <div class="col-4"><input type="text" class="form-control form-control-sm rounded-0"
                          placeholder="Top Note (e.g. Lime)"></div>
                      <div class="col-4"><input type="text" class="form-control form-control-sm rounded-0"
                          placeholder="Heart Note (e.g. Rose)"></div>
                      <div class="col-4"><input type="text" class="form-control form-control-sm rounded-0"
                          placeholder="Base Note (e.g. Patchouli)"></div>
                    </div>
                  </div>

                  <div class="col-12">
                    <label class="form-label small">Fragrance Description</label>
                    <textarea id="add-prod-desc" class="form-control rounded-0" rows="5"
                      placeholder="Narrate the scent experience..."></textarea>
                  </div>

                  <div class="col-12 mt-4">
                    <button class="btn btn-premium w-100 py-3" type="submit">Publish Product</button>
                  </div>
                </div>
              </form>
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