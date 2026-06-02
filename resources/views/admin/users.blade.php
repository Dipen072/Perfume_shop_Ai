@extends('admin.layout.structure')

@section('title', 'Manage Users - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">

      <!-- Page Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="fw-bold font-headings mb-0">Staff & Admin Users</h5>
          <span class="text-xs text-muted">Manage backend console access credentials and roles</span>
        </div>
        <button class="btn btn-premium btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
          <i class="fa-solid fa-user-plus me-1"></i> Invite User
        </button>
      </div>

      <!-- Stats Row -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Total Users</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-total-users">0</h3>
            </div>
            <div class="stat-icon primary"><i class="fa-solid fa-users"></i></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Active</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-active-users">0</h3>
            </div>
            <div class="stat-icon success"><i class="fa-solid fa-circle-check"></i></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
              <span class="text-xs text-muted uppercase d-block mb-1">Administrators</span>
              <h3 class="mb-0 fw-bold font-headings" id="stat-admin-users">0</h3>
            </div>
            <div class="stat-icon gold"><i class="fa-solid fa-shield-halved"></i></div>
          </div>
        </div>
      </div>

      <!-- Users Table -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h6 class="mb-0 fw-bold font-headings">User Directory</h6>
          <div class="input-group" style="width: 240px;">
            <input type="text" id="user-search" class="form-control form-control-sm rounded-0" placeholder="Search by name or email..." onkeyup="filterUsers()">
            <span class="input-group-text bg-white rounded-0 border-start-0"><i class="fa-solid fa-magnifying-glass text-muted small"></i></span>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>User ID</th>
                <th>Name & Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="admin-users-table-body">
              <!-- Rendered via admin.js -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- Add User Modal -->
  <div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-0 border-0 shadow-lg">
        <div class="modal-header bg-navy text-white rounded-0">
          <h5 class="modal-title font-headings fw-bold"><i class="fa-solid fa-user-plus me-2"></i>Invite Staff Member</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form onsubmit="handleAddUser(event)">
          <div class="modal-body p-4">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label small fw-semibold">Full Name *</label>
                <input type="text" id="new-user-name" class="form-control rounded-0" placeholder="e.g. Jane Smith" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Email Address *</label>
                <input type="email" id="new-user-email" class="form-control rounded-0" placeholder="jane@aroma.com" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Role Assignment</label>
                <select id="new-user-role" class="form-select rounded-0">
                  <option value="Administrator">Administrator</option>
                  <option value="Manager">Manager</option>
                  <option value="Editor">Editor</option>
                  <option value="Viewer">Viewer</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Temporary Password *</label>
                <input type="password" id="new-user-pass" class="form-control rounded-0" placeholder="••••••••" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-0 btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-premium rounded-0 btn-sm">Send Invitation</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('extra_js')
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderUsersTable();
      updateUserStats();
    });

    function updateUserStats() {
      const users = JSON.parse(localStorage.getItem("aroma_users")) || [];
      const el = id => document.getElementById(id);
      if (el("stat-total-users")) el("stat-total-users").innerText = users.length;
      if (el("stat-active-users")) el("stat-active-users").innerText = users.filter(u => u.status === "active").length;
      if (el("stat-admin-users")) el("stat-admin-users").innerText = users.filter(u => u.role === "Administrator").length;
    }

    function filterUsers() {
      const q = document.getElementById("user-search").value.toLowerCase();
      document.querySelectorAll("#admin-users-table-body tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? "" : "none";
      });
    }

    function handleAddUser(event) {
      event.preventDefault();
      const users = JSON.parse(localStorage.getItem("aroma_users")) || [];
      const newUser = {
        id: users.length ? Math.max(...users.map(u => u.id)) + 1 : 1,
        name: document.getElementById("new-user-name").value.trim(),
        email: document.getElementById("new-user-email").value.trim(),
        role: document.getElementById("new-user-role").value,
        avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80",
        status: "active",
        date: new Date().toISOString().split("T")[0]
      };
      users.push(newUser);
      localStorage.setItem("aroma_users", JSON.stringify(users));
      showToast(`Invitation sent to ${newUser.email}!`, "success");
      bootstrap.Modal.getInstance(document.getElementById("addUserModal")).hide();
      event.target.reset();
      renderUsersTable();
      updateUserStats();
    }
  </script>
@endsection
