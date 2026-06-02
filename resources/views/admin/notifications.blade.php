@extends('admin.layout.structure')

@section('title', 'Notifications - Aroma Essence')

@section('extra_css')
  <style>
    .notif-item {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      padding: 1rem 1.25rem;
      border-bottom: 1px solid #f1f5f9;
      transition: background 0.15s;
      cursor: pointer;
    }
    .notif-item:hover { background: #fafbfc; }
    .notif-item.unread { background: rgba(212,175,55,0.04); border-left: 3px solid var(--gold-color, #D4AF37); }
    .notif-item.unread:hover { background: rgba(212,175,55,0.08); }
    .notif-icon-wrap {
      width: 40px; height: 40px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0; font-size: 0.9rem;
    }
    .notif-icon-wrap.order { background: rgba(212,175,55,0.12); color: #D4AF37; }
    .notif-icon-wrap.review { background: rgba(245,158,11,0.12); color: #F59E0B; }
    .notif-icon-wrap.system { background: rgba(59,130,246,0.12); color: #3B82F6; }
    .notif-icon-wrap.stock { background: rgba(239,68,68,0.12); color: #EF4444; }
    .notif-unread-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--gold-color, #D4AF37); flex-shrink: 0; margin-top: 6px; }
    .filter-tab { padding: 0.4rem 1rem; font-size: 0.8rem; font-weight: 600; border: 1px solid #e2e8f0; cursor: pointer; background: white; transition: all 0.2s; text-transform: uppercase; letter-spacing: 0.04em; }
    .filter-tab.active { background: var(--navy-color, #111827); color: white; border-color: var(--navy-color, #111827); }
  </style>
@endsection

@section('content')
    <div class="container-fluid py-4">

      <!-- Page Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="fw-bold font-headings mb-0">Notification Centre</h5>
          <span class="text-xs text-muted">Real-time alerts from orders, reviews, stock and system events</span>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-outline-secondary btn-sm" onclick="markAllRead()">
            <i class="fa-solid fa-check-double me-1"></i>Mark All Read
          </button>
          <button class="btn btn-outline-danger btn-sm" onclick="clearAllNotifications()">
            <i class="fa-solid fa-trash me-1"></i>Clear All
          </button>
        </div>
      </div>

      <!-- Stats Row -->
      <div class="row g-3 mb-4">
        <div class="col-sm-3">
          <div class="stat-card text-center py-3">
            <h3 class="mb-0 fw-bold font-headings text-gold" id="notif-total">0</h3>
            <span class="text-xs text-muted uppercase">Total</span>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="stat-card text-center py-3">
            <h3 class="mb-0 fw-bold font-headings" id="notif-unread">0</h3>
            <span class="text-xs text-muted uppercase">Unread</span>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="stat-card text-center py-3">
            <h3 class="mb-0 fw-bold font-headings text-success" id="notif-orders">0</h3>
            <span class="text-xs text-muted uppercase">Orders</span>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="stat-card text-center py-3">
            <h3 class="mb-0 fw-bold font-headings text-warning" id="notif-reviews">0</h3>
            <span class="text-xs text-muted uppercase">Reviews</span>
          </div>
        </div>
      </div>

      <!-- Filter Tabs + List -->
      <div class="admin-card">
        <div class="admin-card-header flex-wrap gap-2">
          <h6 class="mb-0 fw-bold font-headings">All Notifications</h6>
          <div class="d-flex gap-1">
            <button class="filter-tab active" onclick="filterNotifs('all', this)">All</button>
            <button class="filter-tab" onclick="filterNotifs('order', this)">Orders</button>
            <button class="filter-tab" onclick="filterNotifs('review', this)">Reviews</button>
            <button class="filter-tab" onclick="filterNotifs('system', this)">System</button>
          </div>
        </div>
        <div id="notifications-list">
          <!-- Rendered via JS -->
        </div>
      </div>
    </div>
@endsection

@section('extra_js')
  <script>
    let activeFilter = 'all';

    const typeIconMap = {
      order:  { icon: 'fa-cart-shopping',   cls: 'order'  },
      review: { icon: 'fa-star',             cls: 'review' },
      system: { icon: 'fa-circle-info',      cls: 'system' },
      stock:  { icon: 'fa-triangle-exclamation', cls: 'stock' }
    };

    function renderNotifications() {
      const notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
      const list = document.getElementById("notifications-list");

      const filtered = activeFilter === 'all' ? notifs : notifs.filter(n => n.type === activeFilter);

      // Update stats
      document.getElementById("notif-total").innerText   = notifs.length;
      document.getElementById("notif-unread").innerText  = notifs.filter(n => !n.read).length;
      document.getElementById("notif-orders").innerText  = notifs.filter(n => n.type === 'order').length;
      document.getElementById("notif-reviews").innerText = notifs.filter(n => n.type === 'review').length;

      if (filtered.length === 0) {
        list.innerHTML = `
          <div class="text-center py-5">
            <i class="fa-regular fa-bell-slash fs-1 text-muted mb-3"></i>
            <h6 class="text-muted">No notifications found</h6>
            <p class="text-xs text-muted">New activity alerts will appear here automatically.</p>
          </div>`;
        return;
      }

      list.innerHTML = filtered.map(n => {
        const meta = typeIconMap[n.type] || typeIconMap.system;
        return `
          <div class="notif-item ${!n.read ? 'unread' : ''}" onclick="markRead(${n.id})">
            <div class="notif-icon-wrap ${meta.cls}">
              <i class="fa-solid ${meta.icon}"></i>
            </div>
            <div class="flex-grow-1">
              <p class="mb-1 small fw-semibold">${n.message}</p>
              <span class="text-xs text-muted"><i class="fa-regular fa-clock me-1"></i>${n.time}</span>
            </div>
            ${!n.read ? '<div class="notif-unread-dot"></div>' : '<i class="fa-solid fa-check text-success small opacity-50"></i>'}
          </div>
        `;
      }).join('');
    }

    function markRead(id) {
      const notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
      const idx = notifs.findIndex(n => n.id === id);
      if (idx > -1) {
        notifs[idx].read = true;
        localStorage.setItem("aroma_notifications", JSON.stringify(notifs));
        renderNotifications();
      }
    }

    function markAllRead() {
      const notifs = (JSON.parse(localStorage.getItem("aroma_notifications")) || []).map(n => ({ ...n, read: true }));
      localStorage.setItem("aroma_notifications", JSON.stringify(notifs));
      renderNotifications();
      showToast("All notifications marked as read.", "success");
    }

    function clearAllNotifications() {
      if (!confirm("Clear all notifications? This cannot be undone.")) return;
      localStorage.setItem("aroma_notifications", JSON.stringify([]));
      renderNotifications();
      showToast("All notifications cleared.", "warning");
    }

    function filterNotifs(type, el) {
      activeFilter = type;
      document.querySelectorAll(".filter-tab").forEach(t => t.classList.remove("active"));
      el.classList.add("active");
      renderNotifications();
    }

    document.addEventListener("DOMContentLoaded", renderNotifications);
  </script>
@endsection
