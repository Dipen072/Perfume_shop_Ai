  <!-- Dynamic Footer Component Wrapper -->
  <div id="global-footer"></div>
 
  <!-- CDNs scripts: Bootstrap, AOS, Custom scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({ once: true });
  </script>
  
  <script src="{{ asset('website/assets/js/products.js') }}"></script>
  <script src="{{ asset('website/assets/js/app.js') }}"></script>
  <script src="{{ asset('website/assets/js/cart.js') }}"></script>
  @yield('extra_js')
</body>
</html>