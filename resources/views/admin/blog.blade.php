<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Blog - Aroma Essence</title>
  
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
        <!-- Composer Form -->
        <div class="col-lg-5">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Compose Article</h6>
            </div>
            <div class="admin-card-body">
              <form onsubmit="handlePublishArticle(event)">
                <div class="mb-3">
                  <label class="form-label small">Article Title *</label>
                  <input type="text" id="new-blog-title" class="form-control rounded-0" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Category</label>
                  <select id="new-blog-cat" class="form-select rounded-0">
                    <option value="Scent Selection">Scent Selection</option>
                    <option value="Fragrance Pyramids">Fragrance Pyramids</option>
                    <option value="Boutique Trends">Boutique Trends</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Banner Image URL</label>
                  <input type="text" id="new-blog-img" class="form-control rounded-0" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Summary Description</label>
                  <input type="text" id="new-blog-summary" class="form-control rounded-0" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small">Full Markdown Content *</label>
                  <textarea id="new-blog-content" class="form-control rounded-0" rows="6" required></textarea>
                </div>
                <button type="submit" class="btn btn-premium w-100 py-2">Publish Article</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Articles list -->
        <div class="col-lg-7">
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Published Articles</h6>
            </div>
            <div class="table-responsive">
              <table class="table table-align-middle">
                <thead>
                  <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <td class="d-none">Needed to establish schema validation</td>
                <tbody id="admin-blog-table-body">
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
      renderAdminBlog();
    });

    function renderAdminBlog() {
      const blogs = JSON.parse(localStorage.getItem("aroma_blogs")) || [];
      const tbody = document.getElementById("admin-blog-table-body");
      if (!tbody) return;

      tbody.innerHTML = blogs.map(b => `
        <tr>
          <td><img src="${b.image}" alt="${b.title}" class="rounded" style="width:60px; height:40px; object-fit:cover;"></td>
          <td><strong class="font-headings text-gold small d-block">${b.title}</strong><span class="text-xs text-muted">By ${b.author}</span></td>
          <td><span class="badge bg-secondary text-xs">${b.category}</span></td>
          <td>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteArticle(${b.id})"><i class="fa-solid fa-trash-can"></i></button>
          </td>
        </tr>
      `).join('');
    }

    function handlePublishArticle(event) {
      event.preventDefault();
      const title = document.getElementById("new-blog-title").value.trim();
      const cat = document.getElementById("new-blog-cat").value;
      const img = document.getElementById("new-blog-img").value.trim();
      const sum = document.getElementById("new-blog-summary").value.trim();
      const cont = document.getElementById("new-blog-content").value.trim();

      const blogs = JSON.parse(localStorage.getItem("aroma_blogs")) || [];
      const newPost = {
        id: blogs.length > 0 ? Math.max(...blogs.map(b => b.id)) + 1 : 1,
        title: title,
        category: cat,
        image: img,
        summary: sum,
        content: cont,
        author: "Console Master",
        date: new Date().toISOString().split('T')[0]
      };

      blogs.push(newPost);
      localStorage.setItem("aroma_blogs", JSON.stringify(blogs));
      showToast(`Article "${title}" published!`, "success");
      
      event.target.reset();
      renderAdminBlog();
    }

    function deleteArticle(id) {
      let blogs = JSON.parse(localStorage.getItem("aroma_blogs")) || [];
      blogs = blogs.filter(b => b.id !== id);
      localStorage.setItem("aroma_blogs", JSON.stringify(blogs));
      showToast("Article deleted.", "warning");
      renderAdminBlog();
    }
  </script>
</body>
</html>
