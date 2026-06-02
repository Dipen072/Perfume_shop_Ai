@extends('admin.layout.structure')

@section('title', 'Settings - Aroma Essence Admin')

@section('content')
    <div class="container-fluid py-4">
      <div class="mb-4">
        <h5 class="fw-bold font-headings mb-0">System Settings</h5>
        <span class="text-xs text-muted">Configure store preferences, shipping rules, and notifications</span>
      </div>

      <!-- Settings Tab Navigation -->
      <ul class="nav nav-tabs mb-4" id="settingsTabs">
        <li class="nav-item"><button class="nav-link active font-headings fw-bold small text-uppercase" data-bs-toggle="tab" data-bs-target="#tab-general">General</button></li>
        <li class="nav-item"><button class="nav-link font-headings fw-bold small text-uppercase" data-bs-toggle="tab" data-bs-target="#tab-shipping">Shipping</button></li>
        <li class="nav-item"><button class="nav-link font-headings fw-bold small text-uppercase" data-bs-toggle="tab" data-bs-target="#tab-payment">Payment</button></li>
        <li class="nav-item"><button class="nav-link font-headings fw-bold small text-uppercase" data-bs-toggle="tab" data-bs-target="#tab-email">Email</button></li>
        <li class="nav-item"><button class="nav-link font-headings fw-bold small text-uppercase" data-bs-toggle="tab" data-bs-target="#tab-security">Security</button></li>
      </ul>

      <div class="tab-content">
        <!-- General Settings -->
        <div class="tab-pane fade show active" id="tab-general">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">General Store Configuration</h6></div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveSettingsForm(event,'General')">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Store Name</label>
                    <input type="text" class="form-control rounded-0" value="Aroma Essence">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Store Tagline</label>
                    <input type="text" class="form-control rounded-0" value="Discover Your Signature Fragrance">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Support Email</label>
                    <input type="email" class="form-control rounded-0" value="boutique@aromaessence.com">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Support Phone</label>
                    <input type="text" class="form-control rounded-0" value="+1 234 567 890">
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Store Address</label>
                    <input type="text" class="form-control rounded-0" value="123 Luxury Ave, Suite 10, New York, NY 10001">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Default Currency</label>
                    <select class="form-select rounded-0">
                      <option selected>INR (₹)</option>
                      <option>USD ($)</option>
                      <option>EUR (€)</option>
                      <option>GBP (£)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tax Rate (%)</label>
                    <input type="number" class="form-control rounded-0" value="8">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Items Per Page</label>
                    <select class="form-select rounded-0">
                      <option>6</option>
                      <option selected>12</option>
                      <option>24</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" checked>
                      <label class="form-check-label small">Enable Maintenance Mode</label>
                    </div>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Save General Settings</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Shipping Settings -->
        <div class="tab-pane fade" id="tab-shipping">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Shipping & Delivery Rules</h6></div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveSettingsForm(event,'Shipping')">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Standard Shipping Fee (₹)</label>
                    <input type="number" step="0.01" class="form-control rounded-0" value="749.00">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Free Shipping Threshold (₹)</label>
                    <input type="number" step="0.01" class="form-control rounded-0" value="3999.00">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Express Shipping Fee (₹)</label>
                    <input type="number" step="0.01" class="form-control rounded-0" value="1999.00">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Est. Delivery Days</label>
                    <input type="text" class="form-control rounded-0" value="3 - 5 Business Days">
                  </div>
                  <div class="col-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" checked>
                      <label class="form-check-label small">Enable International Shipping</label>
                    </div>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Save Shipping Settings</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Payment Settings -->
        <div class="tab-pane fade" id="tab-payment">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Payment Gateway Configuration</h6></div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveSettingsForm(event,'Payment')">
                <div class="row g-3">
                  <div class="col-12">
                    <h6 class="fw-bold font-headings text-gold mb-3">Stripe Integration</h6>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Stripe Public Key</label>
                    <input type="text" class="form-control rounded-0" placeholder="pk_live_...">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Stripe Secret Key</label>
                    <input type="password" class="form-control rounded-0" placeholder="sk_live_...">
                  </div>
                  <div class="col-12 border-top pt-3">
                    <h6 class="fw-bold font-headings text-gold mb-3">PayPal Integration</h6>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">PayPal Client ID</label>
                    <input type="text" class="form-control rounded-0" placeholder="AX...">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">PayPal Secret</label>
                    <input type="password" class="form-control rounded-0" placeholder="••••••••">
                  </div>
                  <div class="col-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" checked>
                      <label class="form-check-label small">Enable Cash on Delivery (COD)</label>
                    </div>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Save Payment Settings</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Email Settings -->
        <div class="tab-pane fade" id="tab-email">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Email & SMTP Configuration</h6></div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveSettingsForm(event,'Email')">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">SMTP Host</label>
                    <input type="text" class="form-control rounded-0" placeholder="smtp.gmail.com">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">SMTP Port</label>
                    <input type="number" class="form-control rounded-0" value="587">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">Encryption</label>
                    <select class="form-select rounded-0"><option>TLS</option><option>SSL</option></select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">SMTP Username</label>
                    <input type="email" class="form-control rounded-0" placeholder="noreply@aromaessence.com">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">SMTP Password</label>
                    <input type="password" class="form-control rounded-0" placeholder="••••••••">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">From Name</label>
                    <input type="text" class="form-control rounded-0" value="Aroma Essence">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">From Email</label>
                    <input type="email" class="form-control rounded-0" value="boutique@aromaessence.com">
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4 me-2">Save Email Settings</button>
                    <button type="button" class="btn btn-outline-secondary py-2 px-4" onclick="showToast('Test email sent!','success')">Send Test Email</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Security Settings -->
        <div class="tab-pane fade" id="tab-security">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Security & Access Controls</h6></div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveSettingsForm(event,'Security')">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Session Timeout (minutes)</label>
                    <input type="number" class="form-control rounded-0" value="60">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Max Login Attempts</label>
                    <input type="number" class="form-control rounded-0" value="5">
                  </div>
                  <div class="col-12 pt-2">
                    <div class="form-check form-switch mb-2">
                      <input class="form-check-input" type="checkbox" checked>
                      <label class="form-check-label small">Enable Two-Factor Authentication (2FA)</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                      <input class="form-check-input" type="checkbox" checked>
                      <label class="form-check-label small">Log Admin Activity</label>
                    </div>
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox">
                      <label class="form-check-label small">Force HTTPS Redirect</label>
                    </div>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Save Security Settings</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
