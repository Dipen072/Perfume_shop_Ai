<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Banners - Aroma Essence</title>
  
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
      <h5 class="fw-bold font-headings mb-4">Marketing Hero Banners</h5>
      
      <div class="row g-4">
        <!-- Banner 1 -->
        <div class="col-md-6">
          <div class="admin-card">
            <div class="position-relative" style="height:150px; overflow:hidden;">
              <img src="https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80" alt="Banner 1" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <div class="admin-card-body p-3">
              <h6 class="fw-bold font-headings mb-1">Slide 1: Oud Noir Royal</h6>
              <span class="text-xs text-muted d-block mb-3">Subtitle: Bespoke Fragrances</span>
              <button class="btn btn-sm btn-gold py-1 px-3" onclick="showToast('Banner saved!', 'success')">Save Config</button>
            </div>
          </div>
        </div>

        <!-- Banner 2 -->
        <div class="col-md-6">
          <div class="admin-card">
            <div class="position-relative" style="height:150px; overflow:hidden;">
              <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80" alt="Banner 2" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <div class="admin-card-body p-3">
              <h6 class="fw-bold font-headings mb-1">Slide 2: Bleu Intense</h6>
              <span class="text-xs text-muted d-block mb-3">Subtitle: The Fresh Collection</span>
              <button class="btn btn-sm btn-gold py-1 px-3" onclick="showToast('Banner saved!', 'success')">Save Config</button>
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
