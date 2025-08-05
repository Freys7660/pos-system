<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CRM Sales Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
    }

    .sidebar {
      height: 100vh;
      background-color: #1e2a3a;
      color: #fff;
      position: fixed;
      width: 220px;
      overflow-y: auto;
      transition: all 0.3s ease-in-out;
      z-index: 1000;
    }

    .sidebar.collapsed {
      margin-left: -220px;
    }

    .sidebar a {
      color: #cfd8dc;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #34495e;
      color: #fff;
    }

    .sidebar .nav-link {
      padding: 12px 20px;
      display: flex;
      align-items: center;
    }

    .sidebar .nav-link i {
      margin-right: 10px;
    }

    .main-content {
      margin-left: 220px;
      padding: 20px;
      transition: all 0.3s ease-in-out;
    }

    .main-content.collapsed {
      margin-left: 0;
    }

    nav.navbar {
      transition: all 0.3s ease-in-out;
      margin-left: 220px;
    }

    nav.navbar.collapsed {
      margin-left: 0;
    }

    .card a {
      text-decoration: underline;
    }

      body {
      overflow-x: hidden;
    }
    .module-bar {
      width: 80px;
      height: 100vh;
      background-color: #1e1e2f;
      color: white;
      text-align: center;
      padding-top: 1rem;
    }
    .module-bar a {
      display: block;
      color: white;
      font-size: 24px;
      margin: 20px 0;
    }
    .module-bar a:hover {
      color: #0dcaf0;
    }
    .sidebar {
      background-color: #343a40;
      color: white;
      height: 100vh;
      overflow-y: auto;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
@include('admin.body.sidebar')

<!-- Header -->
@include('admin.body.header')

<!-- Main Content -->
  <div class="main-content" id="MainContent">
  <h1 class="my-4">Dashboard</h1>

  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary shadow-sm">
        <div class="card-body">
          <h5 class="card-title">New Leads</h5>
          <a href="#" class="text-white">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Pending Deals</h5>
          <a href="#" class="text-white">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Closed Sales</h5>
          <a href="#" class="text-white">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Cancellations</h5>
          <a href="#" class="text-white">View Details</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts -->
  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light fw-bold text-primary">
          Weekly Revenue Analysis
        </div>
        <div class="card-body">
          <canvas id="areaChart" height="180"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light fw-bold text-success">
          Monthly Sales Overview
        </div>
        <div class="card-body">
          <canvas id="barChart" height="180"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
@include('admin.body.footer')

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Sidebar toggle (if you add toggle button later)
  const toggle = document.getElementById('toggleSidebar');
  if (toggle) {
    toggle.addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainContent').classList.toggle('collapsed');
      document.getElementById('topNavbar').classList.toggle('collapsed');
    });
  }

  // Area Chart
  const ctxArea = document.getElementById('areaChart').getContext('2d');
  new Chart(ctxArea, {
    type: 'line',
    data: {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      datasets: [{
        label: 'Weekly Revenue',
        data: [1200, 1900, 3000, 5000, 2300, 3400, 2200],
        borderColor: 'rgba(0, 123, 255, 1)',
        backgroundColor: 'rgba(0, 123, 255, 0.2)',
        fill: true,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Bar Chart
  const ctxBar = document.getElementById('barChart').getContext('2d');
  new Chart(ctxBar, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Monthly Sales',
        data: [3000, 5000, 4000, 7000, 6000, 8000],
        backgroundColor: 'rgba(255, 99, 132, 0.6)'
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>




</body>
</html>
