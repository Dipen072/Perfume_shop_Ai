@extends('admin.layout.structure')

@section('title', 'Manage Customers - Aroma Essence')

@section('content')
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
@endsection

@section('extra_js')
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
@endsection
