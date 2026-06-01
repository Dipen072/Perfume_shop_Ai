<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Categories - Aroma Essence</title>
  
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
        <!-- Add Category Form -->
        <div class="col-lg-4">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Add Category</h6>
            </div>
            <div class="admin-card-body">
              <form onsubmit="handleAddCategory(event)">
                <div class="mb-3">
                  <label class="form-label small">Category Name *</label>
                  <input type="text" id="new-cat-name" class="form-control rounded-0" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Image URL</label>
                  <input type="text" id="new-cat-img" class="form-control rounded-0" placeholder="https://unsplash.com/..." required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Description</label>
                  <textarea id="new-cat-desc" class="form-control rounded-0" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-2">Create Category</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Categories Table -->
        <div class="col-lg-8">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Active Categories</h6>
            </div>
            <div class="table-responsive">
              <table class="table table-align-middle">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <td class="d-none">Needed to establish schema validation</td>
                <tbody id="admin-categories-table-body">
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
      renderAdminCategories();
    });

    function renderAdminCategories() {
      const cats = JSON.parse(localStorage.getItem("aroma_categories")) || [];
      const tbody = document.getElementById("admin-categories-table-body");
      if (!tbody) return;

      tbody.innerHTML = cats.map(c => `
        <tr>
          <td><img src="${c.image}" alt="${c.name}" class="rounded" style="width:50px; height:50px; object-fit:cover;"></td>
          <td class="fw-bold font-headings text-gold">${c.name}</td>
          <td><span class="text-xs text-muted d-block" style="max-width:300px;">${c.description}</span></td>
          <td>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(${c.id})"><i class="fa-solid fa-trash-can"></i></button>
          </td>
        </tr>
      `).join('');
    }

    function handleAddCategory(event) {
      event.preventDefault();
      const name = document.getElementById("new-cat-name").value.trim();
      const img = document.getElementById("new-cat-img").value.trim();
      const desc = document.getElementById("new-cat-desc").value.trim();

      const cats = JSON.parse(localStorage.getItem("aroma_categories")) || [];
      const newCat = {
        id: cats.length > 0 ? Math.max(...cats.map(c => c.id)) + 1 : 1,
        name: name,
        image: img,
        description: desc
      };

      cats.push(newCat);
      localStorage.setItem("aroma_categories", JSON.stringify(cats));
      showToast(`Category ${name} added successfully!`, "success");
      
      event.target.reset();
      renderAdminCategories();
    }

    function deleteCategory(id) {
      let cats = JSON.parse(localStorage.getItem("aroma_categories")) || [];
      cats = cats.filter(c => c.id !== id);
      localStorage.setItem("aroma_categories", JSON.stringify(cats));
      showToast("Category deleted.", "warning");
      renderAdminCategories();
    }
  </script>
</body>
</html>
