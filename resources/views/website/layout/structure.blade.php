<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Aroma Essence - Discover Your Signature Fragrance')</title>
  <meta name="description" content="@yield('meta_description', 'Discover premium luxury perfumes at Aroma Essence. Browse our curated scents, new arrivals, and best sellers.')">

  <!-- CDNs: Bootstrap 5, Font Awesome, Google Fonts, AOS Animation -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@next/dist/aos.css" rel="stylesheet" />

  <!-- Custom Stylesheets -->
  <link rel="stylesheet" href="{{ asset('website/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/responsive.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/dark-mode.css') }}">

  @yield('extra_css')
</head>
<body>

  <!-- Dynamic Header Component Wrapper -->
  <div id="global-header"></div>

  <!-- Page Content -->
  @yield('content')

  <!-- Dynamic Footer Component Wrapper -->
  <div id="global-footer"></div>

  <!-- CDN Scripts: Bootstrap, AOS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>AOS.init({ once: true });</script>

  <!-- Custom JS -->
  <script src="{{ asset('website/assets/js/products.js') }}"></script>
  <script src="{{ asset('website/assets/js/app.js') }}"></script>
  <script src="{{ asset('website/assets/js/cart.js') }}"></script>

  @yield('extra_js')
</body>
</html>