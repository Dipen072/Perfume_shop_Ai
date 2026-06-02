<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard - Aroma Essence')</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('website/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/dark-mode.css') }}">
  @yield('extra_css')
</head>
<body class="admin-body">

  <!-- Sidebar Component Wrapper -->
  <div id="admin-sidebar" class="admin-sidebar"></div>

  <!-- Main Administrative Wrapper -->
  <div class="admin-wrapper">
    <!-- Sticky Header Wrapper -->
    <div id="admin-header" class="admin-header"></div>

    <!-- Dashboard Content -->
    @yield('content')
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <script src="{{ asset('website/assets/js/products.js') }}"></script>
  <script src="{{ asset('website/assets/js/app.js') }}"></script>
  <script src="{{ asset('website/assets/js/admin.js') }}"></script>
  <script src="{{ asset('website/assets/js/charts.js') }}"></script>

  @yield('extra_js')
</body>
</html>