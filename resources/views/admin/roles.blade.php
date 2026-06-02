@extends('admin.layout.structure')

@section('title', 'Roles & Permissions - Aroma Essence')

@section('extra_css')
  <style>
    .permission-group { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0; padding: 1.25rem; margin-bottom: 1rem; }
    .permission-group h6 { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--gold-color, #D4AF37); margin-bottom: 0.75rem; }
    .perm-check { display: flex; align-items: center; justify-content: space-between; padding: 0.4rem 0; border-bottom: 1px solid #f1f5f9; }
    .perm-check:last-child { border-bottom: none; }
    .role-badge { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.75rem; border: 2px solid; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; cursor: pointer; transition: all 0.2s; }
    .role-badge.admin { border-color: #D4AF37; color: #D4AF37; background: rgba(212,175,55,0.08); }
    .role-badge.manager { border-color: #3B82F6; color: #3B82F6; background: rgba(59,130,246,0.08); }
    .role-badge.editor { border-color: #10B981; color: #10B981; background: rgba(16,185,129,0.08); }
    .role-badge.viewer { border-color: #94A3B8; color: #94A3B8; background: rgba(148,163,184,0.08); }
    .role-card { border: 1px solid #e2e8f0; padding: 1.5rem; transition: box-shadow 0.2s; cursor: pointer; }
    .role-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .role-card.active-role { border-color: var(--gold-color, #D4AF37); box-shadow: 0 0 0 2px rgba(212,175,55,0.2); }
  </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="fw-bold font-headings mb-0">Roles & Permissions</h5>
          <span class="text-xs text-muted">Define access levels for each console staff role</span>
        </div>
      </div>

      <div class="row g-4">
        <!-- Role Selector -->
        <div class="col-lg-4">
          <div class="admin-card h-100">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Available Roles</h6>
            </div>
            <div class="admin-card-body p-3 d-flex flex-column gap-3">
              <div class="role-card active-role" onclick="selectRole('administrator', this)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="role-badge admin"><i class="fa-solid fa-shield-halved"></i> Administrator</span>
                  <span class="badge bg-success text-xs">Full Access</span>
                </div>
                <p class="text-xs text-muted mb-0">Complete unrestricted access to all modules, settings, and data.</p>
              </div>

              <div class="role-card" onclick="selectRole('manager', this)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="role-badge manager"><i class="fa-solid fa-user-tie"></i> Manager</span>
                  <span class="badge bg-primary text-xs">Partial Access</span>
                </div>
                <p class="text-xs text-muted mb-0">Access to orders, products, customers, and reports. No system settings.</p>
              </div>

              <div class="role-card" onclick="selectRole('editor', this)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="role-badge editor"><i class="fa-solid fa-pen-to-square"></i> Editor</span>
                  <span class="badge bg-info text-xs">Content Only</span>
                </div>
                <p class="text-xs text-muted mb-0">Can manage products, blog posts, and banners. No financial data.</p>
              </div>

              <div class="role-card" onclick="selectRole('viewer', this)">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="role-badge viewer"><i class="fa-regular fa-eye"></i> Viewer</span>
                  <span class="badge bg-secondary text-xs">Read Only</span>
                </div>
                <p class="text-xs text-muted mb-0">View-only access to reports and analytics. No write permissions.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Permission Matrix -->
        <div class="col-lg-8">
          <div class="admin-card h-100">
            <div class="admin-card-header">
              <h6 class="mb-0 fw-bold font-headings">Permission Matrix — <span id="active-role-label" class="text-gold">Administrator</span></h6>
              <button class="btn btn-premium btn-sm py-1 px-3" onclick="saveRolePermissions()">Save Changes</button>
            </div>
            <div class="admin-card-body p-4" id="permissions-matrix">
              <!-- Rendered via JS -->
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@section('extra_js')
  <script>
    const permissionsData = {
      administrator: {
        dashboard: { view: true, manage: true },
        products: { view: true, create: true, edit: true, delete: true },
        orders: { view: true, update: true, cancel: true },
        customers: { view: true, edit: true, delete: true },
        coupons: { view: true, create: true, delete: true },
        blog: { view: true, create: true, edit: true, delete: true },
        analytics: { view: true, export: true },
        settings: { view: true, edit: true },
        users: { view: true, create: true, delete: true }
      },
      manager: {
        dashboard: { view: true, manage: false },
        products: { view: true, create: true, edit: true, delete: false },
        orders: { view: true, update: true, cancel: false },
        customers: { view: true, edit: false, delete: false },
        coupons: { view: true, create: true, delete: false },
        blog: { view: true, create: false, edit: false, delete: false },
        analytics: { view: true, export: false },
        settings: { view: false, edit: false },
        users: { view: false, create: false, delete: false }
      },
      editor: {
        dashboard: { view: true, manage: false },
        products: { view: true, create: true, edit: true, delete: false },
        orders: { view: false, update: false, cancel: false },
        customers: { view: false, edit: false, delete: false },
        coupons: { view: false, create: false, delete: false },
        blog: { view: true, create: true, edit: true, delete: false },
        analytics: { view: false, export: false },
        settings: { view: false, edit: false },
        users: { view: false, create: false, delete: false }
      },
      viewer: {
        dashboard: { view: true, manage: false },
        products: { view: true, create: false, edit: false, delete: false },
        orders: { view: true, update: false, cancel: false },
        customers: { view: true, edit: false, delete: false },
        coupons: { view: false, create: false, delete: false },
        blog: { view: true, create: false, edit: false, delete: false },
        analytics: { view: true, export: false },
        settings: { view: false, edit: false },
        users: { view: false, create: false, delete: false }
      }
    };

    let currentRole = 'administrator';

    const moduleIcons = {
      dashboard: 'fa-gauge-high', products: 'fa-bottle-droplet', orders: 'fa-cart-shopping',
      customers: 'fa-users', coupons: 'fa-tag', blog: 'fa-newspaper',
      analytics: 'fa-chart-line', settings: 'fa-gears', users: 'fa-user-shield'
    };

    function selectRole(role, el) {
      currentRole = role;
      document.querySelectorAll(".role-card").forEach(c => c.classList.remove("active-role"));
      el.classList.add("active-role");
      document.getElementById("active-role-label").innerText = role.charAt(0).toUpperCase() + role.slice(1);
      renderPermissionsMatrix();
    }

    function renderPermissionsMatrix() {
      const perms = permissionsData[currentRole];
      const container = document.getElementById("permissions-matrix");
      let html = "";

      Object.entries(perms).forEach(([module, actions]) => {
        const icon = moduleIcons[module] || 'fa-circle';
        html += `
          <div class="permission-group">
            <h6><i class="fa-solid ${icon} me-2"></i>${module.charAt(0).toUpperCase() + module.slice(1)}</h6>
            ${Object.entries(actions).map(([action, enabled]) => `
              <div class="perm-check">
                <span class="small text-muted text-capitalize">${action} ${module}</span>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" role="switch" ${enabled ? 'checked' : ''}>
                </div>
              </div>
            `).join('')}
          </div>
        `;
      });

      container.innerHTML = html;
    }

    function saveRolePermissions() {
      showToast(`Permissions for ${currentRole} role saved successfully!`, "success");
    }

    document.addEventListener("DOMContentLoaded", () => {
      renderPermissionsMatrix();
    });
  </script>
@endsection
