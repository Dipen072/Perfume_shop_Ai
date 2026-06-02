<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal Login - Aroma Essence</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('website/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('website/assets/css/dark-mode.css') }}">
</head>
<body class="bg-navy d-flex align-items-center justify-content-center" style="min-height: 100vh;">

  <div class="card border rounded-0 bg-white shadow-lg p-4 p-md-5" style="max-width: 450px; width:90%;">
    <div class="text-center mb-4">
      <h3 class="font-headings fw-bold mb-1">Aroma Console</h3>
      <p class="text-muted small">Authorized Personnel Authentication Gateway</p>
    </div>
    
    <form onsubmit="handleAdminLogin(event)">
      <div class="form-floating mb-3">
        <input type="email" class="form-control rounded-0" id="admin-email" placeholder="admin@aroma.com" required value="admin@aroma.com">
        <label for="admin-email">Staff Email</label>
      </div>

      <div class="form-floating mb-4 position-relative">
        <input type="password" class="form-control rounded-0" id="admin-pass" placeholder="Password" required value="password">
        <label for="admin-pass">Staff Password</label>
      </div>

      <button class="btn btn-premium w-100 py-3 mb-3" type="submit"><i class="fa-solid fa-lock me-2"></i>Authenticate</button>

      <div class="text-center">
        <a href="/" class="small text-gold text-decoration-none">Return to Boutique Storefront</a>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('website/assets/js/products.js') }}"></script>
  <script src="{{ asset('website/assets/js/app.js') }}"></script>
  
  <script>
    function handleAdminLogin(event) {
      event.preventDefault();
      showToast("Access Granted. Loading console...", "success");
      setTimeout(() => {
        window.location.href = "/admin/dashboard";
      }, 1000);
    }
  </script>
</body>
</html>
