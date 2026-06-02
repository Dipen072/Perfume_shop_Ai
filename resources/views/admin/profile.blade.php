@extends('admin.layout.structure')

@section('title', 'Admin Profile - Aroma Essence')

@section('extra_css')
  <style>
    .profile-avatar-wrap { position: relative; display: inline-block; }
    .profile-avatar { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 4px solid var(--gold-color, #D4AF37); }
    .avatar-edit-btn {
      position: absolute; bottom: 4px; right: 4px;
      width: 30px; height: 30px; border-radius: 50%;
      background: var(--gold-color, #D4AF37); border: 2px solid white;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.7rem; color: #111; cursor: pointer;
    }
    .activity-item { display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9; }
    .activity-item:last-child { border-bottom: none; }
    .activity-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--gold-color, #D4AF37); margin-top: 5px; flex-shrink: 0; }
  </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
      <div class="mb-4">
        <h5 class="fw-bold font-headings mb-0">My Admin Profile</h5>
        <span class="text-xs text-muted">Manage your personal details and account credentials</span>
      </div>

      <div class="row g-4">

        <!-- Left: Avatar + Quick Info -->
        <div class="col-lg-4">
          <!-- Profile Card -->
          <div class="admin-card text-center p-4 mb-4">
            <div class="profile-avatar-wrap mx-auto mb-3">
              <img id="profile-avatar-img" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="Admin Avatar" class="profile-avatar">
              <div class="avatar-edit-btn" onclick="document.getElementById('avatar-file').click()">
                <i class="fa-solid fa-camera"></i>
              </div>
              <input type="file" id="avatar-file" class="d-none" accept="image/*" onchange="previewAvatar(this)">
            </div>
            <h5 class="font-headings fw-bold mb-1" id="profile-display-name">Admin Aroma</h5>
            <span class="badge bg-gold text-dark text-xs mb-2">Administrator</span>
            <p class="text-xs text-muted mb-3">admin@aroma.com</p>
            <div class="row g-2 text-center border-top pt-3">
              <div class="col-4">
                <h6 class="mb-0 fw-bold font-headings text-gold" id="profile-stat-orders">0</h6>
                <span class="text-xs text-muted">Orders</span>
              </div>
              <div class="col-4">
                <h6 class="mb-0 fw-bold font-headings text-gold" id="profile-stat-products">0</h6>
                <span class="text-xs text-muted">Products</span>
              </div>
              <div class="col-4">
                <h6 class="mb-0 fw-bold font-headings text-gold" id="profile-stat-reviews">0</h6>
                <span class="text-xs text-muted">Reviews</span>
              </div>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Recent Activity</h6></div>
            <div class="admin-card-body p-3">
              <div class="activity-item">
                <div class="activity-dot"></div>
                <div>
                  <p class="mb-0 small">Logged into admin console</p>
                  <span class="text-xs text-muted">Just now</span>
                </div>
              </div>
              <div class="activity-item">
                <div class="activity-dot" style="background:#10B981"></div>
                <div>
                  <p class="mb-0 small">Updated product: <strong>Oud Noir Royal</strong></p>
                  <span class="text-xs text-muted">2 hours ago</span>
                </div>
              </div>
              <div class="activity-item">
                <div class="activity-dot" style="background:#3B82F6"></div>
                <div>
                  <p class="mb-0 small">Approved review from <strong>Elena R.</strong></p>
                  <span class="text-xs text-muted">Yesterday</span>
                </div>
              </div>
              <div class="activity-item">
                <div class="activity-dot" style="background:#F59E0B"></div>
                <div>
                  <p class="mb-0 small">Published blog article</p>
                  <span class="text-xs text-muted">3 days ago</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Edit Forms -->
        <div class="col-lg-8">

          <!-- Personal Info -->
          <div class="admin-card mb-4">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings"><i class="fa-regular fa-user text-gold me-2"></i>Personal Information</h6>
            </div>
            <div class="admin-card-body p-4">
              <form onsubmit="saveProfileDetails(event)">
                <div class="row g-3">
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">First Name</label>
                    <input type="text" class="form-control rounded-0" value="Admin" id="profile-first-name">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Last Name</label>
                    <input type="text" class="form-control rounded-0" value="Aroma" id="profile-last-name">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" class="form-control rounded-0" value="admin@aroma.com">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="tel" class="form-control rounded-0" value="+1 234 567 890">
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Bio / Description</label>
                    <textarea class="form-control rounded-0" rows="3">Senior administrator managing the Aroma Essence luxury perfume boutique platform.</textarea>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Time Zone</label>
                    <select class="form-select rounded-0">
                      <option selected>UTC-5 (Eastern Time)</option>
                      <option>UTC+0 (Greenwich)</option>
                      <option>UTC+5:30 (India)</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Language</label>
                    <select class="form-select rounded-0">
                      <option selected>English (US)</option>
                      <option>French</option>
                      <option>Arabic</option>
                    </select>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Save Profile</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Change Password -->
          <div class="admin-card mb-4">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings"><i class="fa-solid fa-lock text-gold me-2"></i>Change Password</h6>
            </div>
            <div class="admin-card-body p-4">
              <form onsubmit="changeAdminPassword(event)">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Current Password</label>
                    <input type="password" id="current-pass" class="form-control rounded-0" placeholder="••••••••" required>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">New Password</label>
                    <input type="password" id="new-pass" class="form-control rounded-0" placeholder="Min. 8 characters" required>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Confirm New Password</label>
                    <input type="password" id="confirm-pass" class="form-control rounded-0" placeholder="Repeat password" required>
                  </div>
                  <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-premium py-2 px-4">Update Password</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Notification Preferences -->
          <div class="admin-card">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings"><i class="fa-regular fa-bell text-gold me-2"></i>Notification Preferences</h6>
            </div>
            <div class="admin-card-body p-4">
              <div class="row g-3">
                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                      <h6 class="mb-0 small fw-semibold">New Order Alerts</h6>
                      <span class="text-xs text-muted">Get notified when a customer places an order</span>
                    </div>
                    <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                      <h6 class="mb-0 small fw-semibold">Review Submissions</h6>
                      <span class="text-xs text-muted">Alert when a new product review is submitted</span>
                    </div>
                    <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                      <h6 class="mb-0 small fw-semibold">Low Stock Warnings</h6>
                      <span class="text-xs text-muted">Notify when product stock falls below threshold</span>
                    </div>
                    <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="mb-0 small fw-semibold">Weekly Analytics Report</h6>
                      <span class="text-xs text-muted">Receive weekly performance summaries via email</span>
                    </div>
                    <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox"></div>
                  </div>
                </div>
                <div class="col-12 mt-2">
                  <button type="button" class="btn btn-premium py-2 px-4" onclick="showToast('Notification preferences saved!','success')">Save Preferences</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const orders   = JSON.parse(localStorage.getItem("aroma_orders"))   || [];
      const products = JSON.parse(localStorage.getItem("aroma_products")) || [];
      const reviews  = JSON.parse(localStorage.getItem("aroma_reviews"))  || [];
      document.getElementById("profile-stat-orders").innerText   = orders.length;
      document.getElementById("profile-stat-products").innerText = products.length;
      document.getElementById("profile-stat-reviews").innerText  = reviews.length;
    });

    function previewAvatar(input) {
      if (!input.files || !input.files[0]) return;
      const reader = new FileReader();
      reader.onload = e => { document.getElementById("profile-avatar-img").src = e.target.result; };
      reader.readAsDataURL(input.files[0]);
      showToast("Avatar updated!", "success");
    }
  </script>
@endsection
