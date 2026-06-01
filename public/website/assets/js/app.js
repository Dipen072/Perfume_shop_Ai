/* 
 * Aroma Essence - Core Client Engine & Component Injector 
 */

document.addEventListener("DOMContentLoaded", () => {
  // Initialize Core Services
  initTheme();
  injectCommonComponents();
  setupScrollListener();
  setupBackToTop();
  setupSkeletonSimulators();
  
  // Initialize AOS if available on the page
  if (typeof AOS !== "undefined") {
    AOS.init({ once: true });
  }
});

// Theme Service (Dark/Light mode)
function initTheme() {
  const activeTheme = localStorage.getItem("aroma_theme") || "light";
  if (activeTheme === "dark") {
    document.body.classList.add("dark-theme");
  } else {
    document.body.classList.remove("dark-theme");
  }
}

function toggleTheme() {
  if (document.body.classList.contains("dark-theme")) {
    document.body.classList.remove("dark-theme");
    localStorage.setItem("aroma_theme", "light");
    showToast("Theme switched to Light Mode", "info");
  } else {
    document.body.classList.add("dark-theme");
    localStorage.setItem("aroma_theme", "dark");
    showToast("Theme switched to Dark Mode", "info");
  }
  // Custom event so other components (like charts) can redraw if needed
  window.dispatchEvent(new Event('themeChanged'));
}

// Component Injector Engine
function injectCommonComponents() {
  // Public Header
  const headerContainer = document.getElementById("global-header");
  if (headerContainer) {
    headerContainer.innerHTML = getPublicHeaderHTML();
    updateCartBadges();
  }

  // Public Footer
  const footerContainer = document.getElementById("global-footer");
  if (footerContainer) {
    footerContainer.innerHTML = getPublicFooterHTML();
  }

  // Admin Sidebar
  const adminSidebar = document.getElementById("admin-sidebar");
  if (adminSidebar) {
    adminSidebar.innerHTML = getAdminSidebarHTML();
    highlightActiveAdminLink();
  }

  // Admin Header
  const adminHeader = document.getElementById("admin-header");
  if (adminHeader) {
    adminHeader.innerHTML = getAdminHeaderHTML();
    renderNotificationsDropdown();
  }
}

// Header & Footer HTML Definitions
function getPublicHeaderHTML() {
  const currentPath = window.location.pathname;
  const isHome = currentPath === '/' || currentPath === '/index';
  const isAdmin = currentPath.includes('/admin/');
  const basePrefix = isAdmin ? '../' : '';
  
  return `
    <div class="announcement-bar text-center">
      <div class="container">
        <span>✨ FREE SHIPPING ON ORDERS OVER $50 &middot; USE CODE: <strong>WELCOME10</strong> ✨</span>
      </div>
    </div>
    <header class="main-header">
      <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
          <a class="navbar-brand" href="/">Aroma Essence<span class="brand-dot">.</span></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          
          <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link ${isHome ? 'active' : ''}" href="/">Home</a>
              </li>
              <li class="nav-item mega-menu">
                <a class="nav-link dropdown-toggle" href="/shop">Shop</a>
                <div class="dropdown-menu mega-menu-dropdown">
                  <div class="row">
                    <div class="col-md-3 col-sm-6 mb-3">
                      <h6 class="filter-title-sub">Collections</h6>
                      <ul class="list-unstyled footer-links">
                        <li><a href="/shop?category=Oud%20%26%20Woody">Oud & Woody</a></li>
                        <li><a href="/shop?category=Floral%20%26%20Sweet">Floral & Sweet</a></li>
                        <li><a href="/shop?category=Fresh%20%26%20Citrus">Fresh & Citrus</a></li>
                        <li><a href="/shop?category=Oriental%20%26%20Spicy">Oriental & Spicy</a></li>
                      </ul>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                      <h6 class="filter-title-sub">Explore</h6>
                      <ul class="list-unstyled footer-links">
                        <li><a href="/new-arrivals">New Arrivals</a></li>
                        <li><a href="/best-sellers">Best Sellers</a></li>
                        <li><a href="/categories">All Categories</a></li>
                        <li><a href="/brands">Brands Directory</a></li>
                      </ul>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                      <h6 class="filter-title-sub">Information</h6>
                      <ul class="list-unstyled footer-links">
                        <li><a href="/about">Our Story</a></li>
                        <li><a href="/blog">Aroma Blog</a></li>
                        <li><a href="/faq">FAQs</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                      </ul>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="p-3 bg-light text-center border">
                        <h6 class="text-gold font-headings fw-bold">Limited Offer</h6>
                        <p class="small text-muted mb-2">Get 25% Off Premium Creed Fragrances</p>
                        <a href="/shop?brand=Creed" class="btn btn-dark btn-sm rounded-0">Shop Now</a>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/new-arrivals">New Arrivals</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/best-sellers">Best Sellers</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/blog">Blog</a>
              </li>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
              <a href="javascript:void(0)" onclick="toggleTheme()" class="text-dark"><i class="fa-regular fa-moon fs-5"></i></a>
              <a href="/wishlist" class="text-dark position-relative">
                <i class="fa-regular fa-heart fs-5"></i>
                <span id="wishlist-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark fs-6 font-headings d-none">0</span>
              </a>
              <a href="/cart" class="text-dark position-relative">
                <i class="fa-solid fa-bag-shopping fs-5"></i>
                <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-navy text-white fs-6 font-headings d-none">0</span>
              </a>
              <div class="dropdown">
                <a href="#" class="text-dark dropdown-toggle no-caret" data-bs-toggle="dropdown"><i class="fa-regular fa-user fs-5"></i></a>
                <ul class="dropdown-menu dropdown-menu-end border shadow-sm" id="user-auth-dropdown">
                  <li class="auth-guest"><a class="dropdown-item" href="/login"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</a></li>
                  <li class="auth-guest"><a class="dropdown-item" href="/register"><i class="fa-solid fa-user-plus me-2"></i>Register</a></li>
                  <li class="auth-user d-none"><div class="px-3 py-2"><h6 class="mb-0 fw-bold auth-user-name">My Account</h6><small class="text-muted auth-user-email"></small></div></li>
                  <li class="auth-user d-none"><hr class="dropdown-divider"></li>
                  <li class="auth-user d-none"><a class="dropdown-item" href="/orders"><i class="fa-solid fa-box me-2"></i>My Orders</a></li>
                  <li class="auth-user d-none"><a class="dropdown-item" href="/wishlist"><i class="fa-regular fa-heart me-2"></i>Wishlist</a></li>
                  <li class="auth-user d-none"><hr class="dropdown-divider"></li>
                  <li class="auth-user d-none">
                    <form id="logout-form" action="/logout" method="POST" style="display:inline;">
                      <input type="hidden" name="_token" value="">
                      <button type="submit" class="dropdown-item text-danger" onclick="handleLogout(event)"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</button>
                    </form>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item text-gold fw-bold" href="${basePrefix}admin/login.html"><i class="fa-solid fa-shield-halved me-2"></i>Admin Dashboard</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </nav>
    </header>
  `;
}

function getPublicFooterHTML() {
  const currentPath = window.location.pathname;
  const isAdmin = currentPath.includes('/admin/');
  const basePrefix = isAdmin ? '../' : '';
  
  return `
    <footer class="main-footer">
      <div class="container">
        <div class="row g-4 mb-5">
          <div class="col-lg-4 col-md-6">
            <h5 class="navbar-brand text-white mb-3">Aroma Essence<span class="brand-dot">.</span></h5>
            <p class="small text-muted mb-4">Discover Your Signature Fragrance. We curate the world's most luxurious and exotic scents for the modern connoisseur.</p>
            <div class="d-flex gap-3">
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;"><i class="fa-brands fa-instagram"></i></a>
              <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;"><i class="fa-brands fa-pinterest-p"></i></a>
            </div>
          </div>
          
          <div class="col-lg-2 col-md-6">
            <h6 class="footer-title">Quick Links</h6>
            <ul class="list-unstyled footer-links">
              <li><a href="/shop">Shop All</a></li>
              <li><a href="/categories">Categories</a></li>
              <li><a href="/brands">Brands Directory</a></li>
              <li><a href="/blog">Latest Articles</a></li>
            </ul>
          </div>
          
          <div class="col-lg-2 col-md-6">
            <h6 class="footer-title">Customer Care</h6>
            <ul class="list-unstyled footer-links">
              <li><a href="/faq">FAQs</a></li>
              <li><a href="/contact">Contact Us</a></li>
              <li><a href="/privacy-policy">Privacy Policy</a></li>
              <li><a href="/terms">Terms of Service</a></li>
            </ul>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <h6 class="footer-title">Newsletter</h6>
            <p class="small text-muted mb-3">Subscribe to receive fragrance guides, exclusive offers, and early product releases.</p>
            <form onsubmit="handleNewsletter(event)">
              <div class="input-group mb-2">
                <input type="email" id="newsletter-email" class="form-control rounded-0" placeholder="Your Email Address" required>
                <button class="btn btn-gold rounded-0 px-3" type="submit">Join</button>
              </div>
            </form>
          </div>
        </div>
        
        <hr style="border-color: rgba(255,255,255,0.1)">
        
        <div class="row align-items-center">
          <div class="col-md-6 text-center text-md-start">
            <span class="small">&copy; 2026 Aroma Essence. All Rights Reserved. Designed by Antigravity.</span>
          </div>
          <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
            <i class="fa-brands fa-cc-visa fs-3 mx-1 text-white opacity-50"></i>
            <i class="fa-brands fa-cc-mastercard fs-3 mx-1 text-white opacity-50"></i>
            <i class="fa-brands fa-cc-paypal fs-3 mx-1 text-white opacity-50"></i>
            <i class="fa-brands fa-cc-apple-pay fs-3 mx-1 text-white opacity-50"></i>
          </div>
        </div>
      </div>
    </footer>
  `;
}

// Newsletter Form Handler
function handleNewsletter(event) {
  event.preventDefault();
  const emailInput = document.getElementById("newsletter-email");
  const email = emailInput.value.trim();
  
  if (email) {
    let subs = JSON.parse(localStorage.getItem("aroma_subscribers")) || [];
    if (subs.some(s => s.email === email)) {
      showToast("You are already subscribed to our newsletter!", "info");
    } else {
      subs.push({ id: Date.now(), email: email, date: new Date().toISOString().split('T')[0] });
      localStorage.setItem("aroma_subscribers", JSON.stringify(subs));
      showToast("Thank you for subscribing! Check your inbox soon.", "success");
    }
    emailInput.value = "";
  }
}

// Admin Template Components
function getAdminSidebarHTML() {
  const currentPath = window.location.pathname;
  
  return `
    <div class="sidebar-brand">
      <a href="dashboard.html" class="d-flex align-items-center text-decoration-none">
        <h5 class="sidebar-brand-text">Aroma Admin<span class="brand-dot">.</span></h5>
      </a>
    </div>
    <ul class="sidebar-menu">
      <li>
        <a href="dashboard.html" class="sidebar-link" data-page="dashboard"><i class="fa-solid fa-chart-line"></i><span class="sidebar-text">Dashboard</span></a>
      </li>
      <li>
        <a href="products.html" class="sidebar-link" data-page="products"><i class="fa-solid fa-bottle-droplet"></i><span class="sidebar-text">Products</span></a>
      </li>
      <li>
        <a href="categories.html" class="sidebar-link" data-page="categories"><i class="fa-solid fa-tags"></i><span class="sidebar-text">Categories</span></a>
      </li>
      <li>
        <a href="brands.html" class="sidebar-link" data-page="brands"><i class="fa-solid fa-bookmark"></i><span class="sidebar-text">Brands</span></a>
      </li>
      <li>
        <a href="orders.html" class="sidebar-link" data-page="orders"><i class="fa-solid fa-cart-shopping"></i><span class="sidebar-text">Orders</span></a>
      </li>
      <li>
        <a href="customers.html" class="sidebar-link" data-page="customers"><i class="fa-solid fa-users"></i><span class="sidebar-text">Customers</span></a>
      </li>
      <li>
        <a href="reviews.html" class="sidebar-link" data-page="reviews"><i class="fa-solid fa-star"></i><span class="sidebar-text">Reviews</span></a>
      </li>
      <li>
        <a href="coupons.html" class="sidebar-link" data-page="coupons"><i class="fa-solid fa-ticket"></i><span class="sidebar-text">Coupons</span></a>
      </li>
      <li>
        <a href="blog.html" class="sidebar-link" data-page="blog"><i class="fa-solid fa-newspaper"></i><span class="sidebar-text">Blogs</span></a>
      </li>
      <li>
        <a href="banners.html" class="sidebar-link" data-page="banners"><i class="fa-solid fa-image"></i><span class="sidebar-text">Banners</span></a>
      </li>
      <li>
        <a href="subscribers.html" class="sidebar-link" data-page="subscribers"><i class="fa-solid fa-envelope-open-text"></i><span class="sidebar-text">Subscribers</span></a>
      </li>
      <li>
        <a href="analytics.html" class="sidebar-link" data-page="analytics"><i class="fa-solid fa-square-poll-vertical"></i><span class="sidebar-text">Analytics</span></a>
      </li>
      <li>
        <a href="users.html" class="sidebar-link" data-page="users"><i class="fa-solid fa-user-shield"></i><span class="sidebar-text">Users</span></a>
      </li>
      <li>
        <a href="roles.html" class="sidebar-link" data-page="roles"><i class="fa-solid fa-users-gear"></i><span class="sidebar-text">Roles</span></a>
      </li>
      <li>
        <a href="notifications.html" class="sidebar-link" data-page="notifications"><i class="fa-solid fa-bell"></i><span class="sidebar-text">Notifications</span></a>
      </li>
      <li>
        <a href="settings.html" class="sidebar-link" data-page="settings"><i class="fa-solid fa-gears"></i><span class="sidebar-text">Settings</span></a>
      </li>
      <li>
        <a href="profile.html" class="sidebar-link" data-page="profile"><i class="fa-solid fa-id-card"></i><span class="sidebar-text">Profile</span></a>
      </li>
      <li class="mt-4">
        <a href="../index.html" class="sidebar-link text-danger"><i class="fa-solid fa-arrow-right-from-bracket"></i><span class="sidebar-text">View Store</span></a>
      </li>
    </ul>
  `;
}

function getAdminHeaderHTML() {
  const currentPath = window.location.pathname;
  let pageName = "Dashboard";
  if (currentPath.includes("products.html")) pageName = "Products";
  else if (currentPath.includes("add-product.html")) pageName = "Add Product";
  else if (currentPath.includes("edit-product.html")) pageName = "Edit Product";
  else if (currentPath.includes("categories.html")) pageName = "Categories";
  else if (currentPath.includes("brands.html")) pageName = "Brands";
  else if (currentPath.includes("orders.html")) pageName = "Orders";
  else if (currentPath.includes("customers.html")) pageName = "Customers";
  else if (currentPath.includes("reviews.html")) pageName = "Reviews";
  else if (currentPath.includes("coupons.html")) pageName = "Coupons";
  else if (currentPath.includes("blog.html")) pageName = "Blogs";
  else if (currentPath.includes("banners.html")) pageName = "Banners";
  else if (currentPath.includes("subscribers.html")) pageName = "Subscribers";
  else if (currentPath.includes("analytics.html")) pageName = "Analytics";
  else if (currentPath.includes("users.html")) pageName = "Users";
  else if (currentPath.includes("roles.html")) pageName = "Roles";
  else if (currentPath.includes("notifications.html")) pageName = "Notifications";
  else if (currentPath.includes("settings.html")) pageName = "Settings";
  else if (currentPath.includes("profile.html")) pageName = "Profile";

  return `
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-light d-lg-none" onclick="toggleAdminSidebar()"><i class="fa-solid fa-bars"></i></button>
      <h4 class="mb-0 fw-bold d-none d-sm-block">${pageName}</h4>
      <nav aria-label="breadcrumb" class="d-none d-md-block ms-3">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="dashboard.html" class="text-muted">Admin</a></li>
          <li class="breadcrumb-item active" aria-current="page">${pageName}</li>
        </ol>
      </nav>
    </div>
    
    <div class="d-flex align-items-center gap-3">
      <div class="header-search d-none d-lg-block">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" class="form-control" placeholder="Search everything..." onkeyup="handleGlobalSearch(this.value)">
      </div>
      
      <!-- Dark Mode Switcher -->
      <a href="javascript:void(0)" onclick="toggleTheme()" class="quick-action-btn"><i class="fa-regular fa-moon"></i></a>
      
      <!-- Notifications Center -->
      <div class="dropdown">
        <a href="#" class="quick-action-btn position-relative" data-bs-toggle="dropdown" id="notif-bell">
          <i class="fa-regular fa-bell"></i>
          <span id="admin-notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger fs-6 d-none">0</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end border shadow-lg p-0" style="width: 320px;" id="admin-notifications-dropdown">
          <!-- Populated by JS -->
        </ul>
      </div>
      
      <!-- Profile Dropdown -->
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="Admin Avatar" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;">
        </a>
        <ul class="dropdown-menu dropdown-menu-end border shadow-lg">
          <li class="px-3 py-2">
            <h6 class="mb-0 fw-bold">Admin Aroma</h6>
            <small class="text-muted">Administrator</small>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="profile.html"><i class="fa-regular fa-user me-2"></i>My Profile</a></li>
          <li><a class="dropdown-item" href="settings.html"><i class="fa-solid fa-gears me-2"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="login.html"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  `;
}

// Sidebars & Badges Utils
function highlightActiveAdminLink() {
  const currentPath = window.location.pathname;
  const links = document.querySelectorAll(".sidebar-link");
  links.forEach(link => {
    const page = link.getAttribute("data-page");
    if (page && currentPath.includes(page)) {
      link.classList.add("active");
    }
  });
}

function toggleAdminSidebar() {
  const sidebar = document.getElementById("admin-sidebar");
  const wrapper = document.querySelector(".admin-wrapper");
  if (sidebar && wrapper) {
    sidebar.classList.toggle("mobile-open");
    sidebar.classList.toggle("collapsed");
    wrapper.classList.toggle("expanded");
  }
}

function updateCartBadges() {
  const cart = JSON.parse(localStorage.getItem("aroma_cart")) || [];
  const wishlist = JSON.parse(localStorage.getItem("aroma_wishlist")) || [];
  
  const cartBadge = document.getElementById("cart-badge");
  const wishlistBadge = document.getElementById("wishlist-badge");
  
  const cartCount = cart.reduce((total, item) => total + item.qty, 0);
  const wishlistCount = wishlist.length;

  if (cartBadge) {
    if (cartCount > 0) {
      cartBadge.innerText = cartCount;
      cartBadge.classList.remove("d-none");
    } else {
      cartBadge.classList.add("d-none");
    }
  }

  if (wishlistBadge) {
    if (wishlistCount > 0) {
      wishlistBadge.innerText = wishlistCount;
      wishlistBadge.classList.remove("d-none");
    } else {
      wishlistBadge.classList.add("d-none");
    }
  }
}

// Notifications Rendering Helper
function renderNotificationsDropdown() {
  const notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
  const dropdown = document.getElementById("admin-notifications-dropdown");
  const badge = document.getElementById("admin-notif-badge");
  
  if (!dropdown) return;
  
  const unreadCount = notifs.filter(n => !n.read).length;
  if (badge) {
    if (unreadCount > 0) {
      badge.innerText = unreadCount;
      badge.classList.remove("d-none");
    } else {
      badge.classList.add("d-none");
    }
  }

  let html = `
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
      <h6 class="mb-0 fw-bold">Notifications</h6>
      <a href="javascript:void(0)" onclick="markAllNotificationsRead()" class="small text-gold text-decoration-none">Mark all read</a>
    </div>
    <div style="max-height: 250px; overflow-y: auto;">
  `;

  if (notifs.length === 0) {
    html += `<div class="p-4 text-center text-muted small">No notifications found</div>`;
  } else {
    notifs.forEach(n => {
      html += `
        <a href="notifications.html" class="dropdown-item p-3 border-bottom d-flex align-items-start gap-2 ${n.read ? '' : 'bg-light'}">
          <div class="mt-1">
            ${n.type === 'order' ? '<i class="fa-solid fa-cart-shopping text-gold"></i>' : 
              n.type === 'review' ? '<i class="fa-solid fa-star text-accent text-warning"></i>' : 
              '<i class="fa-solid fa-circle-info text-info"></i>'}
          </div>
          <div>
            <p class="mb-1 small text-wrap" style="white-space: normal;">${n.message}</p>
            <small class="text-muted text-xs">${n.time}</small>
          </div>
        </a>
      `;
    });
  }

  html += `
    </div>
    <div class="p-2 border-top text-center">
      <a href="notifications.html" class="small text-muted text-decoration-none d-block">View all notification updates</a>
    </div>
  `;
  
  dropdown.innerHTML = html;
}

function markAllNotificationsRead() {
  let notifs = JSON.parse(localStorage.getItem("aroma_notifications")) || [];
  notifs = notifs.map(n => ({ ...n, read: true }));
  localStorage.setItem("aroma_notifications", JSON.stringify(notifs));
  renderNotificationsDropdown();
  showToast("All notifications marked as read", "success");
}

// Toast Notifications Helper
function showToast(message, type = "success") {
  let container = document.querySelector(".toast-container");
  if (!container) {
    container = document.createElement("div");
    container.className = "toast-container";
    document.body.appendChild(container);
  }

  const toastId = "toast_" + Date.now();
  const bgClass = type === "success" ? "bg-success text-white" : 
                    type === "danger" ? "bg-danger text-white" : 
                    type === "info" ? "bg-dark text-white" : "bg-warning text-dark";
  const icon = type === "success" ? '<i class="fa-solid fa-circle-check me-2"></i>' : 
                 type === "danger" ? '<i class="fa-solid fa-circle-exclamation me-2"></i>' : 
                 type === "info" ? '<i class="fa-solid fa-circle-info me-2"></i>' : '<i class="fa-solid fa-triangle-exclamation me-2"></i>';

  const toastHTML = `
    <div id="${toastId}" class="toast align-items-center ${bgClass} border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          ${icon}${message}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  `;

  container.insertAdjacentHTML("beforeend", toastHTML);
  const element = document.getElementById(toastId);
  const toast = new bootstrap.Toast(element, { delay: 3000 });
  toast.show();

  element.addEventListener("hidden.bs.toast", () => {
    element.remove();
  });
}

// Skeleton loading timer simulator
function setupSkeletonSimulators() {
  const skeletons = document.querySelectorAll(".skeleton-loader-placeholder");
  const contents = document.querySelectorAll(".skeleton-loader-content");
  
  if (skeletons.length > 0) {
    setTimeout(() => {
      skeletons.forEach(s => s.classList.add("d-none"));
      contents.forEach(c => c.classList.remove("d-none"));
    }, 600); // simulate fast page fetch
  }
}

// Header scroll effect
function setupScrollListener() {
  const header = document.querySelector(".main-header");
  if (header) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        header.classList.add("scrolled");
      } else {
        header.classList.remove("scrolled");
      }
    });
  }
}

// Back to top behavior
function setupBackToTop() {
  const btn = document.createElement("button");
  btn.className = "back-to-top";
  btn.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
  document.body.appendChild(btn);

  window.addEventListener("scroll", () => {
    if (window.scrollY > 300) {
      btn.classList.add("show");
    } else {
      btn.classList.remove("show");
    }
  });

  btn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}

// Global search dummy filter mock
function handleGlobalSearch(val) {
  // Can be extended to filter products or trigger standard search redirect
  console.log("Searching everywhere for:", val);
}

// Global Pricing & Currency Conversion Service (1 USD = 83 INR)
function formatPrice(amount) {
  if (typeof amount !== 'number') {
    amount = parseFloat(amount) || 0;
  }
  const inrAmount = Math.round(amount * 83);
  return '₹' + inrAmount.toLocaleString('en-IN');
}
