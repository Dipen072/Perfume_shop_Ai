<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Brands - Aroma Essence</title>
  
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
        <!-- Add Brand Form -->
        <div class="col-lg-4">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Add Brand</h6>
            </div>
            <div class="admin-card-body">
              <form onsubmit="handleAddBrand(event)">
                <div class="mb-3">
                  <label class="form-label small">Brand Name *</label>
                  <input type="text" id="new-brand-name" class="form-control rounded-0" required>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-2">Create Brand</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Brands Table -->
        <div class="col-lg-8">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Active Brands</h6>
            </div>
            <div class="table-responsive">
              <table class="table table-align-middle">
                <thead>
                  <tr>
                    <th>Brand ID</th>
                    <th>Brand Name</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <td class="d-none">Needed to establish schema validation</td>
                <tbody id="admin-brands-table-body">
                  <!-- Rendered dynamically -->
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
  
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderAdminBrands();
    });

    function renderAdminBrands() {
      const brands = JSON.parse(localStorage.getItem("aroma_brands")) || [];
      const tbody = document.getElementById("admin-brands-table-body");
      if (!tbody) return;

      tbody.innerHTML = brands.map(b => `
        <tr>
          <td><span class="text-xs text-muted">#BR-${b.id}</span></td>
          <td class="fw-bold font-headings text-gold">${b.name}</td>
          <td>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteBrand(${b.id})"><i class="fa-solid fa-trash-can"></i></button>
          </td>
        </tr>
      `).join('');
    }

    function handleAddBrand(event) {
      event.preventDefault();
      const name = document.getElementById("new-brand-name").value.trim();

      const brands = JSON.parse(localStorage.getItem("aroma_brands")) || [];
      const newBrand = {
        id: brands.length > 0 ? Math.max(...brands.map(b => b.id)) + 1 : 1,
        name: name
      };

      brands.push(newBrand);
      localStorage.setItem("aroma_brands", JSON.stringify(brands));
      showToast(`Brand ${name} created successfully!`, "success");
      
      event.target.reset();
      renderAdminBrands();
    }

    function deleteBrand(id) {
      let brands = JSON.parse(localStorage.getItem("aroma_brands")) || [];
      brands = brands.filter(b => b.id !== id);
      localStorage.setItem("aroma_brands", JSON.stringify(brands));
      showToast("Brand deleted.", "warning");
      renderAdminBrands();
    }
  </script>
</body>
</html>
