<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PURELIS Skincare Dashboard</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- Chart.js for charts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-[#f4f7f4] text-gray-700 min-h-screen flex">

  <!-- SIDEBAR -->
  <aside class="w-64 bg-[#f2f6f2] border-r border-gray-200 flex flex-col justify-between p-4 min-h-screen">
    <div>
      <!-- Logo -->
      <div class="flex flex-col items-center justify-center my-6">
        <div class="flex items-center space-x-2">
          <!-- Leaf Icon logo -->
          <i data-lucide="sprout" class="w-8 h-8 text-[#3A6B35]"></i>
        </div>
        <h1 class="text-xl font-bold tracking-widest text-[#2D302E] mt-1">PURELIS</h1>
        <span class="text-[10px] tracking-widest text-gray-500 font-medium -mt-1">SKINCARE</span>
      </div>

      <!-- Navigation Links -->
      <nav class="space-y-1.5 mt-8 text-sm font-medium">
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-[#3E6B3B] text-white rounded-lg font-semibold shadow-sm">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
          <span>Dashboard</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="shopping-cart" class="w-4 h-4"></i>
          <span>Orders</span>
        </a>
        <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="box" class="w-4 h-4"></i>
          <span>Products</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="grid" class="w-4 h-4"></i>
          <span>Categories</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="user" class="w-4 h-4"></i>
          <span>Customers (Users)</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="user-check" class="w-4 h-4"></i>
          <span>Admins</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="message-square" class="w-4 h-4"></i>
          <span>Reviews</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="file-text" class="w-4 h-4"></i>
          <span>Blog Posts</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="tag" class="w-4 h-4"></i>
          <span>Coupons</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="image" class="w-4 h-4"></i>
          <span>Banners</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="settings" class="w-4 h-4"></i>
          <span>Settings</span>
        </a>
      </nav>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="flex-1 flex flex-col">

    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
      <!-- Search Input -->
      <div class="relative w-96">
        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input 
          type="text" 
          placeholder="Search orders, products, users..." 
          class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-green-600"
        />
      </div>

      <!-- Right Header Info -->
      <div class="flex items-center gap-6">
        <!-- Notification Icon -->
        <div class="relative cursor-pointer">
          <i data-lucide="bell" class="w-5 h-5 text-gray-600"></i>
          <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full font-bold">3</span>
        </div>

        <!-- User Profile -->
        <div class="flex items-center gap-3 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=100" alt="Admin" class="w-9 h-9 rounded-full object-cover">
          <div class="text-left">
            <h4 class="text-sm font-semibold text-gray-800 leading-tight">Admin</h4>
            <p class="text-xs text-gray-400">Super Admin</p>
          </div>
          <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
        </div>
      </div>
    </header>

    <!-- DASHBOARD CONTENT AREA -->
    <main class="p-8 space-y-6 flex-1 overflow-y-auto">

      <!-- Title & Date Filter -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
          <p class="text-sm text-gray-500 mt-1">Welcome back! Here's what's happening with your store today.</p>
        </div>
        <!-- Date Selector -->
        <button class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm text-gray-600 shadow-sm hover:bg-gray-50">
          <i data-lucide="calendar" class="w-4 h-4 text-gray-500"></i>
          <span>Sep 1, 2026 - Sep 30, 2026</span>
          <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 ml-2"></i>
        </button>
      </div>

      <!-- METRIC CARDS -->
      <div class="grid grid-cols-4 gap-6">
        
        <!-- Total Orders -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#EBF4EC] flex items-center justify-center text-[#3E6B3B]">
              <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-xs font-medium text-gray-500">Total Orders</p>
              <h3 class="text-2xl font-bold text-gray-900">1,284</h3>
            </div>
          </div>
          <div class="mt-4 pt-2 flex items-center gap-1 text-xs text-green-600 font-medium">
            <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
            <span>12%</span>
            <span class="text-gray-400 ml-1">from last month</span>
          </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#EBF4EC] flex items-center justify-center text-[#3E6B3B]">
              <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-xs font-medium text-gray-500">Total Customers</p>
              <h3 class="text-2xl font-bold text-gray-900">856</h3>
            </div>
          </div>
          <div class="mt-4 pt-2 flex items-center gap-1 text-xs text-green-600 font-medium">
            <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
            <span>8%</span>
            <span class="text-gray-400 ml-1">from last month</span>
          </div>
        </div>

        <!-- Total Products -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#EBF4EC] flex items-center justify-center text-[#3E6B3B]">
              <i data-lucide="box" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-xs font-medium text-gray-500">Total Products</p>
              <h3 class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</h3>
            </div>
          </div>
          <div class="mt-4 pt-2 flex items-center gap-1 text-xs text-green-600 font-medium">
            <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
            <span>5%</span>
            <span class="text-gray-400 ml-1">from last month</span>
          </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#EBF4EC] flex items-center justify-center text-[#3E6B3B]">
              <i data-lucide="dollar-sign" class="w-6 h-6"></i>
            </div>
            <div>
              <p class="text-xs font-medium text-gray-500">Total Revenue</p>
              <h3 class="text-2xl font-bold text-gray-900">$12,450</h3>
            </div>
          </div>
          <div class="mt-4 pt-2 flex items-center gap-1 text-xs text-green-600 font-medium">
            <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
            <span>18%</span>
            <span class="text-gray-400 ml-1">from last month</span>
          </div>
        </div>

      </div>

      <!-- CHARTS SECTION -->
      <div class="grid grid-cols-3 gap-6">

        <!-- Sales Overview Chart (Bar Chart) -->
        <div class="col-span-2 bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800 text-base">Sales Overview</h3>
            <div class="flex items-center gap-4 text-xs text-gray-500">
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#B2D8B2]"></span>
                <span>Orders</span>
              </div>
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#3E6B3B]"></span>
                <span>Revenue</span>
              </div>
            </div>
          </div>
          <div class="h-64">
            <canvas id="salesChart"></canvas>
          </div>
        </div>

        <!-- Order Status (Doughnut Chart) -->
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col justify-between">
          <h3 class="font-bold text-gray-800 text-base mb-2">Order Status</h3>
          
          <div class="flex items-center justify-between">
            <!-- Donut Chart Container -->
            <div class="relative w-40 h-40 flex items-center justify-center">
              <canvas id="orderStatusChart"></canvas>
              <div class="absolute text-center">
                <span class="block text-sm font-bold text-gray-800">1,284</span>
                <span class="block text-[10px] text-gray-400">Orders</span>
              </div>
            </div>

            <!-- Legend Items -->
            <div class="space-y-3 text-xs w-28">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full bg-[#3E6B3B]"></span>
                  <span class="text-gray-600">Completed</span>
                </div>
                <span class="font-bold text-gray-800">62%</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full bg-[#90C890]"></span>
                  <span class="text-gray-600">Processing</span>
                </div>
                <span class="font-bold text-gray-800">18%</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full bg-[#D4EAD4]"></span>
                  <span class="text-gray-600">Pending</span>
                </div>
                <span class="font-bold text-gray-800">12%</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                  <span class="text-gray-600">Cancelled</span>
                </div>
                <span class="font-bold text-gray-800">8%</span>
              </div>
            </div>
          </div>
        </div>

      </div>

    </main>
  </div>

  <!-- Lucide Icon Script Initialization -->
  <script>
    lucide.createIcons();

    // Sales Overview Bar Chart Configuration
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
        datasets: [
          {
            label: 'Orders',
            data: [400, 480, 520, 680, 850, 920, 1100, 1100, 1280],
            backgroundColor: '#C5E1A5',
            borderRadius: 3,
            barThickness: 12
          },
          {
            label: 'Revenue',
            data: [580, 750, 850, 950, 1150, 1200, 1450, 1580, 1750],
            backgroundColor: '#3E6B3B',
            borderRadius: 3,
            barThickness: 12
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            max: 2000,
            ticks: {
              stepSize: 500,
              color: '#9CA3AF',
              font: { size: 10 }
            },
            grid: {
              color: '#F3F4F6'
            }
          },
          x: {
            ticks: {
              color: '#9CA3AF',
              font: { size: 10 }
            },
            grid: { display: false }
          }
        }
      }
    });

    // Order Status Doughnut Chart Configuration
    const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: ['Completed', 'Processing', 'Pending', 'Cancelled'],
        datasets: [{
          data: [62, 18, 12, 8],
          backgroundColor: ['#3E6B3B', '#90C890', '#D4EAD4', '#CBD5E1'],
          borderWidth: 0,
          hoverOffset: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true }
        }
      }
    });
  </script>
</body>
</html>