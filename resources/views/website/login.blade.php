@extends('website.layout.structure')

@section('title', 'Login - Aroma Essence')
@section('meta_description', 'Sign in to your Aroma Essence account to access your orders, wishlist, and profile.')

@section('extra_css')
  <style>
    .auth-section {
      min-height: calc(100vh - 140px);
      display: flex;
      align-items: center;
      background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
      padding: 3rem 0;
    }
    .auth-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-top: 4px solid var(--gold-color, #D4AF37);
      border-radius: 0;
      padding: 2.5rem;
      box-shadow: 0 8px 40px rgba(0,0,0,0.08);
    }
    .auth-logo {
      font-family: 'Montserrat', sans-serif;
      font-weight: 800;
      font-size: 1.4rem;
      color: var(--navy-color, #111827);
      letter-spacing: -0.5px;
    }
    .auth-logo span { color: var(--gold-color, #D4AF37); }
    .auth-divider {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: #94a3b8;
      font-size: 0.78rem;
      margin: 1.25rem 0;
    }
    .auth-divider::before, .auth-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }
    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      border: 1px solid #e2e8f0;
      background: white;
      padding: 0.6rem 1rem;
      font-size: 0.83rem;
      font-weight: 600;
      transition: background 0.2s, border-color 0.2s;
      cursor: pointer;
      width: 100%;
    }
    .social-btn:hover { background: #f8fafc; border-color: #cbd5e1; }
    .form-control:focus { border-color: var(--gold-color, #D4AF37); box-shadow: 0 0 0 3px rgba(212,175,55,0.12); }
    .pass-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      padding: 0;
      cursor: pointer;
      z-index: 5;
      font-size: 0.9rem;
    }
    .pass-toggle:hover { color: var(--gold-color, #D4AF37); }
  </style>
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
          <div class="auth-card">

            <!-- Logo -->
            <div class="text-center mb-4">
              <div class="auth-logo mb-2">AROMA <span>ESSENCE</span></div>
              <h4 class="font-headings fw-bold mb-1">Welcome Back</h4>
              <p class="text-muted small mb-0">Sign in to your account to continue</p>
            </div>

            <!-- Login Form -->
            <form id="login-form" onsubmit="handleStoreLogin(event)" novalidate>
              <div class="mb-3">
                <label class="form-label small fw-semibold" for="login-email">Email Address</label>
                <input type="email" class="form-control rounded-0" id="login-email" placeholder="you@example.com" required>
              </div>

              <div class="mb-3 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label small fw-semibold mb-0" for="login-pass">Password</label>
                  <a href="forgot-password.html" class="small text-gold text-decoration-none">Forgot password?</a>
                </div>
                <input type="password" class="form-control rounded-0 pe-5" id="login-pass" placeholder="••••••••" required>
                <button type="button" class="pass-toggle" onclick="togglePass('login-pass', 'login-icon')" aria-label="Toggle password">
                  <i class="fa-regular fa-eye-slash" id="login-icon"></i>
                </button>
              </div>

              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember-me">
                <label class="form-check-label small" for="remember-me">Keep me signed in</label>
              </div>

              <button type="submit" class="btn btn-premium w-100 py-3 mb-3" id="login-btn">
                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Sign In
              </button>
            </form>

            <!-- Social Login -->
            <div class="auth-divider">or continue with</div>
            <div class="d-flex gap-2 mb-4">
              <button class="social-btn" onclick="showToast('Google login coming soon!','info')">
                <i class="fa-brands fa-google text-danger"></i> Google
              </button>
              <button class="social-btn" onclick="showToast('Facebook login coming soon!','info')">
                <i class="fa-brands fa-facebook text-primary"></i> Facebook
              </button>
            </div>

            <!-- Register Link -->
            <p class="text-center small text-muted mb-0">
              Don't have an account?
              <a href="register.html" class="text-gold fw-bold text-decoration-none">Create one free</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    function togglePass(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon  = document.getElementById(iconId);
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      } else {
        input.type = 'password';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      }
    }

    function handleStoreLogin(e) {
      e.preventDefault();
      const btn = document.getElementById('login-btn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Signing in...';
      setTimeout(() => {
        showToast('Signed in successfully! Welcome back.', 'success');
        setTimeout(() => { window.location.href = 'index.html'; }, 900);
      }, 800);
    }
  </script>
@endsection
