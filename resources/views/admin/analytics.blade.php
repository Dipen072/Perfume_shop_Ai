@extends('admin.layout.structure')

@section('title', 'Analytics Reports - Aroma Essence')

@section('content')
    <div class="container-fluid py-4">
      <h5 class="fw-bold font-headings mb-4">Extended Analytical Reports</h5>

      <div class="row g-4">
        <!-- Visitor traffic -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Daily Visitor Traffic</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="visitorChart"></canvas></div>
          </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Monthly Revenue Map ($)</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="revenueChartExtended"></canvas></div>
          </div>
        </div>

        <!-- Category Pie Chart -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Conversions by Category</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="categoryConversionChart"></canvas></div>
          </div>
        </div>

        <!-- Stock Doughnut -->
        <div class="col-lg-6">
          <div class="admin-card">
            <div class="admin-card-header"><h6 class="mb-0 fw-bold font-headings">Inventory Levels</h6></div>
            <div class="admin-card-body" style="height:250px;"><canvas id="stockStatusChart"></canvas></div>
          </div>
        </div>
      </div>
    </div>
@endsection
