/* 
 * Aroma Essence - Dashboard Analytics Charting Config 
 */

let charts = {};

document.addEventListener("DOMContentLoaded", () => {
  renderAllCharts();
  
  // Listen for dark theme switches to redraw charts with correct grid colors
  window.addEventListener('themeChanged', () => {
    destroyAllCharts();
    renderAllCharts();
  });
});

function destroyAllCharts() {
  Object.keys(charts).forEach(key => {
    if (charts[key]) {
      charts[key].destroy();
    }
  });
  charts = {};
}

function renderAllCharts() {
  const isDark = document.body.classList.contains("dark-theme");
  const textColor = isDark ? "#94A3B8" : "#64748B";
  const gridColor = isDark ? "#1E293B" : "#F1F5F9";

  const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        labels: {
          color: textColor,
          font: { family: 'Poppins', size: 11 }
        }
      }
    },
    scales: {
      x: {
        grid: { color: gridColor },
        ticks: { color: textColor, font: { family: 'Poppins', size: 10 } }
      },
      y: {
        grid: { color: gridColor },
        ticks: { color: textColor, font: { family: 'Poppins', size: 10 } }
      }
    }
  };

  // 1. Revenue Analytics (Line)
  const revCtx = document.getElementById("revenueChart");
  if (revCtx) {
    charts.revenue = new Chart(revCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Revenue ($)',
          data: [15000, 23000, 18000, 31000, 27000, 42000],
          borderColor: '#D4AF37',
          backgroundColor: 'rgba(212, 175, 55, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4
        }]
      },
      options: chartOptions
    });
  }

  // 2. Sales Analytics (Bar)
  const salesCtx = document.getElementById("salesChart");
  if (salesCtx) {
    charts.sales = new Chart(salesCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Perfumes Sold',
          data: [120, 190, 150, 240, 210, 310],
          backgroundColor: '#111827',
          borderColor: '#111827',
          borderWidth: 1,
          borderRadius: 4
        }]
      },
      options: chartOptions
    });
    // Adjust colors for dark mode bar chart
    if (isDark) {
      charts.sales.data.datasets[0].backgroundColor = '#D4AF37';
      charts.sales.update();
    }
  }

  // 3. Monthly Orders (Line)
  const ordersCtx = document.getElementById("ordersChart");
  if (ordersCtx) {
    charts.orders = new Chart(ordersCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Total Orders',
          data: [85, 125, 95, 160, 140, 210],
          borderColor: '#10B981',
          backgroundColor: 'rgba(16, 185, 129, 0.1)',
          borderWidth: 2.5,
          tension: 0.3,
          fill: true
        }]
      },
      options: chartOptions
    });
  }

  // 4. Customer Growth (Line)
  const custCtx = document.getElementById("customersChart");
  if (custCtx) {
    charts.customers = new Chart(custCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'New Customers',
          data: [40, 75, 55, 90, 85, 130],
          borderColor: '#F59E0B',
          backgroundColor: 'rgba(245, 158, 11, 0.1)',
          borderWidth: 2.5,
          tension: 0.3,
          fill: true
        }]
      },
      options: chartOptions
    });
  }

  // 5. Category Sales Distribution (Doughnut)
  const catCtx = document.getElementById("categoryChart");
  if (catCtx) {
    charts.category = new Chart(catCtx, {
      type: 'doughnut',
      data: {
        labels: ['Oud & Woody', 'Floral & Sweet', 'Fresh & Citrus', 'Oriental & Spicy'],
        datasets: [{
          data: [40, 25, 20, 15],
          backgroundColor: [
            '#111827',
            '#D4AF37',
            '#F59E0B',
            '#10B981'
          ],
          borderWidth: isDark ? 2 : 1,
          borderColor: isDark ? '#0f172a' : '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'right',
            labels: {
              color: textColor,
              font: { family: 'Poppins', size: 11 }
            }
          }
        }
      }
    });
  }

  // 6. Top Brands Performance (PolarArea)
  const brandCtx = document.getElementById("brandsChart");
  if (brandCtx) {
    charts.brands = new Chart(brandCtx, {
      type: 'polarArea',
      data: {
        labels: ['Aroma Essence', 'Chanel', 'Dior', 'Creed', 'Tom Ford'],
        datasets: [{
          data: [85, 65, 50, 90, 75],
          backgroundColor: [
            'rgba(17, 24, 39, 0.8)',
            'rgba(212, 175, 55, 0.8)',
            'rgba(245, 158, 11, 0.8)',
            'rgba(16, 185, 129, 0.8)',
            'rgba(239, 68, 68, 0.8)'
          ],
          borderWidth: isDark ? 2 : 1,
          borderColor: isDark ? '#0f172a' : '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'right',
            labels: {
              color: textColor,
              font: { family: 'Poppins', size: 11 }
            }
          }
        },
        scales: {
          r: {
            grid: { color: gridColor },
            angleLines: { color: gridColor },
            ticks: { display: false }
          }
        }
      }
    });
  }
}
