<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product - Aroma Essence</title>
  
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
        <h5 class="fw-bold font-headings mb-0">Modify Fragrance Details</h5>
      </div>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Product Details</h6>
            </div>
            <div class="admin-card-body">
              <form id="edit-prod-page-form" onsubmit="handleEditProductSubmit(event)">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small">Product Name *</label>
                    <input type="text" id="edit-page-name" class="form-control rounded-0" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">SKU Code *</label>
                    <input type="text" id="edit-page-sku" class="form-control rounded-0" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Category</label>
                    <select id="edit-page-category" class="form-select rounded-0">
                      <option value="Oud & Woody">Oud & Woody</option>
                      <option value="Floral & Sweet">Floral & Sweet</option>
                      <option value="Fresh & Citrus">Fresh & Citrus</option>
                      <option value="Oriental & Spicy">Oriental & Spicy</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Brand</label>
                    <select id="edit-page-brand" class="form-select rounded-0">
                      <option value="Aroma Essence">Aroma Essence</option>
                      <option value="Chanel">Chanel</option>
                      <option value="Dior">Dior</option>
                      <option value="Creed">Creed</option>
                      <option value="Tom Ford">Tom Ford</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Price (₹) *</label>
                    <input type="number" step="0.01" id="edit-page-price" class="form-control rounded-0" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Sale Price (₹)</label>
                    <input type="number" step="0.01" id="edit-page-sale-price" class="form-control rounded-0">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small">Stock Volume *</label>
                    <input type="number" id="edit-page-stock" class="form-control rounded-0" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label small">Fragrance Description</label>
                    <textarea id="edit-page-desc" class="form-control rounded-0" rows="5"></textarea>
                  </div>
                  
                  <div class="col-12 mt-4">
                    <button class="btn btn-premium w-100 py-3" type="submit">Save Changes</button>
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
  
  <!-- Page specific loader script -->
  <script>
    let editProductId = null;

    document.addEventListener("DOMContentLoaded", () => {
      const params = new URLSearchParams(window.location.search);
      editProductId = parseInt(params.get("id"));
      
      if (!editProductId) {
        window.location.href = "products.html";
        return;
      }
      
      loadProductToEditPage(editProductId);
    });

    function loadProductToEditPage(id) {
      const prods = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const prod = prods.find(p => p.id === id);
      
      if (!prod) {
        showToast("Product not found!", "danger");
        setTimeout(() => { window.location.href = "products.html"; }, 1000);
        return;
      }

      document.getElementById("edit-page-name").value = prod.name;
      document.getElementById("edit-page-sku").value = prod.sku;
      document.getElementById("edit-page-category").value = prod.category;
      document.getElementById("edit-page-brand").value = prod.brand;
      document.getElementById("edit-page-price").value = prod.price;
      document.getElementById("edit-page-sale-price").value = prod.salePrice || "";
      document.getElementById("edit-page-stock").value = prod.stock;
      document.getElementById("edit-page-desc").value = prod.description;
    }

    function handleEditProductSubmit(event) {
      event.preventDefault();
      const prods = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const idx = prods.findIndex(p => p.id === editProductId);

      if (idx === -1) {
        showToast("Error updating product.", "danger");
        return;
      }

      prods[idx].name = document.getElementById("edit-page-name").value.trim();
      prods[idx].sku = document.getElementById("edit-page-sku").value.trim();
      prods[idx].category = document.getElementById("edit-page-category").value;
      prods[idx].brand = document.getElementById("edit-page-brand").value;
      prods[idx].price = parseFloat(document.getElementById("edit-page-price").value);
      const saleVal = document.getElementById("edit-page-sale-price").value;
      prods[idx].salePrice = saleVal !== "" ? parseFloat(saleVal) : null;
      prods[idx].stock = parseInt(document.getElementById("edit-page-stock").value);
      prods[idx].description = document.getElementById("edit-page-desc").value.trim();

      localStorage.setItem("aroma_products", JSON.stringify(prods));
      showToast("Product details updated successfully!", "success");
      
      setTimeout(() => {
        window.location.href = "products.html";
      }, 1000);
    }
  </script>
</body>
</html>
