<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analytics Reports - Aroma Essence</title>
  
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
      <h5 class="fw-bold font-headings mb-4">Extended Analytical Reports</h5>

      <div class="row g-4">
        <!-- Visitor traffic -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Daily Visitor Traffic</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="visitorChart"></canvas></div>
          </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Monthly Revenue Map ($)</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="revenueChartExtended"></canvas></div>
          </div>
        </div>

        <!-- Category Pie Chart -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Conversions by Category</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="categoryConversionChart"></canvas></div>
          </div>
        </div>

        <!-- Stock Doughnut -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Inventory Levels</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="stockStatusChart"></canvas></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <script src="../assets/js/products.js"></script>
  <script src="../assets/js/app.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script src="../assets/js/charts.js"></script>
</body>
</html>
