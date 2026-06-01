@extends('website.layout.structure')

@section('title', 'Reset Password - Aroma Essence')

@section('content')
  <!-- Forgot Password Form -->
  <section class="py-5">
    <div class="container py-4">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card border rounded-0 bg-white p-4 p-md-5 shadow-sm" data-aos="fade-up">
            <div class="text-center mb-4">
              <h3 class="font-headings fw-bold mb-1">Recover Password</h3>
              <p class="text-muted small">Enter your email and we'll send you instructions to reset your account password</p>
            </div>
            
            <form onsubmit="handleForgotPassword(event)">
              <!-- Email -->
              <div class="form-floating mb-4">
                <input type="email" class="form-control rounded-0" id="reset-email" placeholder="name@example.com" required>
                <label for="reset-email">Email Address</label>
              </div>

              <button class="btn btn-premium w-100 py-3 mb-3" type="submit">Send Reset link</button>

              <div class="text-center small">
                Remember your password? <a href="login.html" class="text-gold fw-bold">Sign In</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    function handleForgotPassword(event) {
      event.preventDefault();
      showToast("Reset instructions sent to your email address.", "success");
      setTimeout(() => {
        window.location.href = "login.html";
      }, 1500);
    }
  </script>
@endsection
