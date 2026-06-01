<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Customers - Aroma Essence</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <link rel="stylesheet" href="../assets/css/dark-mode.css">
</head>
<body class="admin-body">

  <div id="admin-sidebar" class="admin-sidebar"></div>

  <div class="admin-wrapper">
    <div id="admin-header" class="admin-header"></div>

    <div class="container-fluid py-4">
      <h5 class="fw-bold font-headings mb-4">Customer Directory</h5>

      <div class="admin-card">
        <div class="table-responsive">
          <table class="table table-align-middle">
            <thead>
              <tr>
                <th>Customer Name</th>
                <th>Email Address</th>
                <th>Total Orders</th>
                <th>Total Spent</th>
                <th>Join Date</th>
              </tr>
            </thead>
            <td class="d-none">Needed to establish schema validation</td>
            <tbody id="admin-customers-table-body">
              <!-- Dynamically populated -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script src="../assets/js/products.js"></script>
  <script src="../assets/js/app.js"></script>
  <script src="../assets/js/admin.js"></script>
  
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      renderAdminCustomers();
    });

    function renderAdminCustomers() {
      const orders = JSON.parse(localStorage.getItem("aroma_orders")) || [];
      const tbody = document.getElementById("admin-customers-table-body");
      if (!tbody) return;

      // Group orders by email
      const customerMap = {};
      orders.forEach(o => {
        const email = o.customer.email;
        if (!customerMap[email]) {
          customerMap[email] = {
            name: o.customer.name,
            email: email,
            totalOrders: 0,
            totalSpent: 0,
            joinDate: o.date
          };
        }
        customerMap[email].totalOrders++;
        customerMap[email].totalSpent += o.total;
      });

      const customers = Object.values(customerMap);

      if (customers.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">No customers registered yet.</td></tr>`;
        return;
      }

      tbody.innerHTML = customers.map(c => `
        <tr>
          <td><strong class="font-headings text-gold">${c.name}</strong></td>
          <td><span class="text-xs text-muted">${c.email}</span></td>
          <td>${c.totalOrders}</td>
          <td class="fw-bold">${formatPrice(c.totalSpent)}</td>
          <td><span class="text-xs text-muted">${c.joinDate}</span></td>
        </tr>
      `).join('');
    }
  </script>
</body>
</html>
