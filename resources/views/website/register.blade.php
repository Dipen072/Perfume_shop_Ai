@extends('website.layout.structure')

@section('title', 'Register Account - Aroma Essence')
@section('meta_description', 'Register an account with Aroma Essence to track orders, save favorites, and receive exclusive offers.')

@section('extra_css')
  <style>
    .auth-section {
      min-height: calc(100vh - 140px);
      display: flex;
      align-items: center;
      background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
      padding: 4rem 0;
    }
    .auth-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-top: 4px solid var(--gold-color, #D4AF37);
      border-radius: 0;
      padding: 3rem;
      box-shadow: 0 10px 50px rgba(0,0,0,0.06);
    }
    .auth-logo {
      font-family: 'Montserrat', sans-serif;
      font-weight: 800;
      font-size: 1.6rem;
      color: var(--navy-color, #111827);
      letter-spacing: -0.5px;
    }
    .auth-logo span { color: var(--gold-color, #D4AF37); }
    .form-control:focus, .form-select:focus { 
      border-color: var(--gold-color, #D4AF37); 
      box-shadow: 0 0 0 3px rgba(212,175,55,0.12); 
    }
    .pass-strength-bar {
      height: 4px;
      width: 100%;
      background-color: #e2e8f0;
      margin-top: 6px;
      transition: all 0.3s ease;
    }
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
    .gender-btn-group .btn-check:checked + .btn-outline-gold {
      background-color: var(--gold-color, #D4AF37);
      color: #000;
      border-color: var(--gold-color, #D4AF37);
    }
    .btn-outline-gold {
      color: var(--gold-color, #D4AF37);
      border-color: var(--gold-color, #D4AF37);
      border-radius: 0;
      transition: all 0.2s;
    }
    .btn-outline-gold:hover {
      background-color: rgba(212,175,55,0.1);
      color: var(--gold-color, #D4AF37);
    }
    .otp-verified-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      font-size: 0.75rem;
      color: #10b981;
      font-weight: 600;
    }
    .captcha-box {
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      padding: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .captcha-challenge {
      font-family: monospace;
      font-weight: bold;
      letter-spacing: 3px;
      background: #e2e8f0;
      padding: 0.35rem 0.75rem;
      user-select: none;
    }
  </style>
@endsection

@section('content')
  <section class="auth-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
          <div class="auth-card">

            <!-- Logo -->
            <div class="text-center mb-5">
              <div class="auth-logo mb-2">AROMA <span>ESSENCE</span></div>
              <h4 class="font-headings fw-bold mb-1">Create Account</h4>
              <p class="text-muted small mb-0">Join us for luxury shopping privileges and olfactory updates</p>
            </div>

            <form id="register-form" onsubmit="handleRegistration(event)" novalidate>
              
              <!-- Section 1: Personal Details -->
              <h6 class="font-headings text-gold fw-bold text-uppercase letter-spacing-1 mb-3 border-bottom pb-2">1. Personal Information</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-first-name">First Name *</label>
                  <input type="text" class="form-control rounded-0" id="reg-first-name" required placeholder="e.g. Clara">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-last-name">Last Name *</label>
                  <input type="text" class="form-control rounded-0" id="reg-last-name" required placeholder="e.g. Sterling">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-dob">Date of Birth *</label>
                  <input type="date" class="form-control rounded-0" id="reg-dob" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold d-block">Gender</label>
                  <div class="btn-group gender-btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="reg-gender" id="gender-male" value="male" checked>
                    <label class="btn btn-outline-gold" for="gender-male">Male</label>
                    
                    <input type="radio" class="btn-check" name="reg-gender" id="gender-female" value="female">
                    <label class="btn btn-outline-gold" for="gender-female">Female</label>
                    
                    <input type="radio" class="btn-check" name="reg-gender" id="gender-other" value="other">
                    <label class="btn btn-outline-gold" for="gender-other">Other</label>
                  </div>
                </div>
              </div>

              <!-- Section 2: Account Details -->
              <h6 class="font-headings text-gold fw-bold text-uppercase letter-spacing-1 mb-3 border-bottom pb-2">2. Account Credentials</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-username">Username <span class="text-muted">(Optional)</span></label>
                  <input type="text" class="form-control rounded-0" id="reg-username" placeholder="e.g. clarasterl">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-email">Email Address *</label>
                  <input type="email" class="form-control rounded-0" id="reg-email" required placeholder="you@example.com">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold" for="reg-mobile">Mobile Number *</label>
                  <div class="input-group">
                    <span class="input-group-text rounded-0 bg-light">+1</span>
                    <input type="tel" class="form-control rounded-0" id="reg-mobile" required placeholder="555-0199">
                  </div>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                  <button type="button" class="btn btn-dark rounded-0 w-100 py-2" id="send-otp-btn" onclick="sendOTP()">
                    <i class="fa-solid fa-paper-plane me-1"></i> Send OTP Verification
                  </button>
                </div>
                
                <!-- OTP Input (Hidden initially) -->
                <div class="col-12 d-none" id="otp-container">
                  <div class="bg-light p-3 border">
                    <label class="form-label small fw-bold">Enter 4-Digit OTP Code sent to email/mobile *</label>
                    <div class="d-flex gap-2">
                      <input type="text" class="form-control rounded-0 text-center fw-bold" id="otp-code" maxlength="4" style="width: 120px; letter-spacing: 5px;">
                      <button type="button" class="btn btn-gold rounded-0 px-4" onclick="verifyOTP()">Verify</button>
                    </div>
                    <span class="text-xs text-muted mt-2 d-block" id="otp-timer-info">Resend OTP in <span id="otp-countdown">30</span>s</span>
                  </div>
                </div>
                <div class="col-12 d-none" id="otp-verified-info">
                  <span class="otp-verified-badge"><i class="fa-solid fa-circle-check"></i> OTP verified successfully</span>
                </div>
              </div>

              <!-- Section 3: Password Settings -->
              <h6 class="font-headings text-gold fw-bold text-uppercase letter-spacing-1 mb-3 border-bottom pb-2">3. Security</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6 position-relative">
                  <label class="form-label small fw-semibold" for="reg-pass">Password *</label>
                  <div class="position-relative">
                    <input type="password" class="form-control rounded-0 pe-5" id="reg-pass" required placeholder="Min. 8 characters" oninput="checkPassStrength()">
                    <button type="button" class="pass-toggle" onclick="togglePass('reg-pass', 'reg-pass-icon')">
                      <i class="fa-regular fa-eye-slash" id="reg-pass-icon"></i>
                    </button>
                  </div>
                  <div class="pass-strength-bar" id="strength-bar"></div>
                  <small class="text-xs text-muted mt-1 d-block" id="strength-label">Password strength: Weak</small>
                </div>
                <div class="col-md-6 position-relative">
                  <label class="form-label small fw-semibold" for="reg-confirm-pass">Confirm Password *</label>
                  <div class="position-relative">
                    <input type="password" class="form-control rounded-0 pe-5" id="reg-confirm-pass" required placeholder="Confirm your password">
                    <button type="button" class="pass-toggle" onclick="togglePass('reg-confirm-pass', 'reg-confirm-icon')">
                      <i class="fa-regular fa-eye-slash" id="reg-confirm-icon"></i>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Section 4: Address Info -->
              <h6 class="font-headings text-gold fw-bold text-uppercase letter-spacing-1 mb-3 border-bottom pb-2">4. Address & Location</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-4">
                  <label class="form-label small fw-semibold" for="reg-country">Country *</label>
                  <select class="form-select rounded-0" id="reg-country" required onchange="handleCountryChange()">
                    <option value="" disabled selected>Select country</option>
                    <option value="US">United States</option>
                    <option value="CA">Canada</option>
                    <option value="GB">United Kingdom</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold" for="reg-state">State / Region *</label>
                  <select class="form-select rounded-0" id="reg-state" required>
                    <option value="" disabled selected>Select state</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold" for="reg-city">City *</label>
                  <input type="text" class="form-control rounded-0" id="reg-city" required placeholder="City name">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold" for="reg-zip">PIN Code / ZIP Code *</label>
                  <input type="text" class="form-control rounded-0" id="reg-zip" required placeholder="e.g. 10001">
                </div>
              </div>

              <!-- Section 5: Verification & Agreements -->
              <h6 class="font-headings text-gold fw-bold text-uppercase letter-spacing-1 mb-3 border-bottom pb-2">5. Verification & Agreements</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Captcha Verification *</label>
                  <div class="captcha-box">
                    <span class="captcha-challenge" id="captcha-display">Loading...</span>
                    <button type="button" class="btn btn-sm btn-link text-dark p-0" onclick="generateCaptcha()"><i class="fa-solid fa-arrows-rotate"></i></button>
                  </div>
                  <input type="text" class="form-control rounded-0 mt-2" id="reg-captcha-input" required placeholder="Enter captcha code shown above">
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-end">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="agree-terms" required>
                    <label class="form-check-label small" for="agree-terms">
                      I agree to the <a href="terms.html" class="text-gold text-decoration-none fw-bold">Terms & Conditions</a>
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="subscribe-newsletter">
                    <label class="form-check-label small" for="subscribe-newsletter">
                      Subscribe to newsletter for exclusive olfactory updates (Optional)
                    </label>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-premium w-100 py-3 mt-3" id="register-btn">
                <i class="fa-solid fa-user-plus me-2"></i> Register Account
              </button>
            </form>

            <!-- Login Link -->
            <p class="text-center small text-muted mb-0 mt-4">
              Already have an account?
              <a href="login.html" class="text-gold fw-bold text-decoration-none">Sign In instead</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('extra_js')
  <script>
    // Country to State mapping
    const statesMap = {
      US: ['New York', 'California', 'Texas', 'Florida', 'Illinois'],
      CA: ['Ontario', 'Quebec', 'British Columbia', 'Alberta'],
      GB: ['Greater London', 'Scotland', 'Wales', 'Northern Ireland']
    };

    function handleCountryChange() {
      const country = document.getElementById('reg-country').value;
      const stateSelect = document.getElementById('reg-state');
      
      stateSelect.innerHTML = '<option value="" disabled selected>Select state</option>';
      if (statesMap[country]) {
        statesMap[country].forEach(state => {
          const opt = document.createElement('option');
          opt.value = state;
          opt.textContent = state;
          stateSelect.appendChild(opt);
        });
      }
    }

    // Toggle password visibility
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

    // Password strength check
    function checkPassStrength() {
      const pass = document.getElementById('reg-pass').value;
      const bar = document.getElementById('strength-bar');
      const label = document.getElementById('strength-label');
      
      let strength = 0;
      if (pass.length >= 8) strength++;
      if (/[A-Z]/.test(pass)) strength++;
      if (/[0-9]/.test(pass)) strength++;
      if (/[^A-Za-z0-9]/.test(pass)) strength++;

      if (pass === "") {
        bar.style.backgroundColor = '#e2e8f0';
        bar.style.width = '100%';
        label.innerText = 'Password strength: Empty';
      } else if (strength <= 1) {
        bar.style.backgroundColor = '#ef4444';
        bar.style.width = '25%';
        label.innerText = 'Password strength: Weak';
      } else if (strength === 2 || strength === 3) {
        bar.style.backgroundColor = '#f59e0b';
        bar.style.width = '60%';
        label.innerText = 'Password strength: Medium';
      } else if (strength === 4) {
        bar.style.backgroundColor = '#10b981';
        bar.style.width = '100%';
        label.innerText = 'Password strength: Strong';
      }
    }

    // Send simulated OTP
    let otpSent = false;
    let otpVerified = false;
    let timerInterval = null;

    function sendOTP() {
      const email = document.getElementById('reg-email').value.trim();
      const mobile = document.getElementById('reg-mobile').value.trim();

      if (!email || !mobile) {
        showToast('Please fill in Email and Mobile Number first.', 'warning');
        return;
      }

      otpSent = true;
      document.getElementById('otp-container').classList.remove('d-none');
      document.getElementById('send-otp-btn').innerText = 'Resend OTP';
      showToast('A verification OTP code "1234" has been sent to your contacts.', 'info');
      
      let countdown = 30;
      const display = document.getElementById('otp-countdown');
      display.innerText = countdown;

      if (timerInterval) clearInterval(timerInterval);
      timerInterval = setInterval(() => {
        countdown--;
        display.innerText = countdown;
        if (countdown <= 0) {
          clearInterval(timerInterval);
          document.getElementById('otp-timer-info').innerHTML = 'You can now resend OTP code.';
        }
      }, 1000);
    }

    function verifyOTP() {
      const code = document.getElementById('otp-code').value.trim();
      if (code === '1234') {
        otpVerified = true;
        document.getElementById('otp-container').classList.add('d-none');
        document.getElementById('otp-verified-info').classList.remove('d-none');
        document.getElementById('send-otp-btn').classList.add('d-none');
        showToast('Contact verified successfully!', 'success');
      } else {
        showToast('Invalid OTP code. Try entering "1234".', 'danger');
      }
    }

    // Captcha generation
    let captchaCode = "";
    function generateCaptcha() {
      const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
      let code = "";
      for (let i = 0; i < 6; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      captchaCode = code;
      document.getElementById('captcha-display').innerText = code;
    }

    // Register submit handling
    function handleRegistration(e) {
      e.preventDefault();
      
      const form = document.getElementById('register-form');
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        showToast('Please fill out all required fields.', 'warning');
        return;
      }

      const pass = document.getElementById('reg-pass').value;
      const confirmPass = document.getElementById('reg-confirm-pass').value;
      if (pass !== confirmPass) {
        showToast('Passwords do not match.', 'danger');
        return;
      }

      if (otpSent && !otpVerified) {
        showToast('Please verify your Mobile/Email via OTP code.', 'warning');
        return;
      }

      const captchaInput = document.getElementById('reg-captcha-input').value.trim();
      if (captchaInput !== captchaCode) {
        showToast('Invalid Captcha code.', 'danger');
        return;
      }

      const btn = document.getElementById('register-btn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Processing Registration...';
      
      setTimeout(() => {
        showToast('Registration successful! Redirecting to login...', 'success');
        setTimeout(() => { window.location.href = 'login.html'; }, 1200);
      }, 1000);
    }

    // Initialize Captcha on page load
    document.addEventListener('DOMContentLoaded', () => {
      generateCaptcha();
    });
  </script>
@endsection
