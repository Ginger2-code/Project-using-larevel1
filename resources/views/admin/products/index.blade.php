<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PURELIS Skincare - Products</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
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
      <div class="flex flex-col items-center justify-center my-4">
        <div class="flex items-center space-x-2">
          <i data-lucide="sprout" class="w-7 h-7 text-[#3A6B35]"></i>
        </div>
        <h1 class="text-xl font-bold tracking-widest text-[#2D302E] mt-1">PURELIS</h1>
        <span class="text-[9px] tracking-widest text-gray-500 font-medium -mt-1">SKINCARE</span>
      </div>

      <!-- Navigation Links -->
      <nav class="space-y-1 mt-6 text-sm font-medium">
        <a href="{{ route('admin.dashboard') }}"
          class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="home" class="w-4 h-4"></i>
          <span>Dashboard</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="shopping-cart" class="w-4 h-4"></i>
          <span>Orders</span>
        </a>
        <!-- Active Nav Link -->
        <a href="#"
          class="flex items-center gap-3 px-4 py-2.5 bg-[#3E6B3B] text-white rounded-lg font-semibold shadow-sm">
          <i data-lucide="box" class="w-4 h-4"></i>
          <span>Products</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="grid" class="w-4 h-4"></i>
          <span>Categories</span>
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-600 hover:bg-gray-100 rounded-lg">
          <i data-lucide="user" class="w-4 h-4"></i>
          <span>Customers</span>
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

    <!-- Logout -->
    <div class="pt-4 border-t border-gray-200">
      <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
        <i data-lucide="log-out" class="w-4 h-4"></i>
        <span>Logout</span>
      </a>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="flex-1 flex flex-col">

    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
      <!-- Search Input -->
      <div class="relative w-96">
        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input type="text" placeholder="Search products, orders, customers..."
          class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-green-600" />
      </div>

      <!-- Right Profile Section -->
      <div class="flex items-center gap-6">
        <div class="relative cursor-pointer">
          <i data-lucide="bell" class="w-5 h-5 text-gray-600"></i>
          <span
            class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full font-bold">3</span>
        </div>

        <div class="flex items-center gap-3 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=100"
            alt="Admin" class="w-8 h-8 rounded-full object-cover">
          <div class="text-left">
            <h4 class="text-xs font-semibold text-gray-800 leading-tight">Admin</h4>
            <p class="text-[10px] text-gray-400">Super Admin</p>
          </div>
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
        </div>
      </div>
    </header>

    <!-- PAGE MAIN CONTENT -->
    <main class="p-8 space-y-6 flex-1 overflow-y-auto">

      <!-- Header & Add Button -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Products</h1>
          <p class="text-xs text-gray-500 mt-1">Manage your products, add new products, update information, or remove
            products.</p>
        </div>
        <!-- Add Product Button -->
        <a href="{{ route('create-product') }}"
          class="flex items-center gap-2 bg-[#3E6B3B] hover:bg-[#335930] text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
          <i data-lucide="plus" class="w-4 h-4"></i>
          <span>Add Product</span>
        </a>
        <!-- <button type="button" class="flex items-center gap-2 bg-[#3E6B3B] hover:bg-[#335930] text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition" onclick="window.location.href='/admin/product/add'">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Product</span>
        </button> -->
      </div>

      <!-- FILTERS ROW -->
      <div class="flex items-center gap-3">
        <!-- Search Products -->
        <div class="relative w-80">
          <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
          <input type="text" placeholder="Search products..."
            class="w-full bg-white border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-xs text-gray-700 focus:outline-none" />
        </div>

        <!-- All Categories Dropdown -->
        <select
          class="bg-white border border-gray-200 text-xs text-gray-600 rounded-lg px-4 py-2 focus:outline-none cursor-pointer">
          <option>All Categories</option>
          <option>Cleansers</option>
          <option>Serums</option>
          <option>Moisturizers</option>
          <option>Sun Care</option>
        </select>

        <!-- All Status Dropdown -->
        <select
          class="bg-white border border-gray-200 text-xs text-gray-600 rounded-lg px-4 py-2 focus:outline-none cursor-pointer">
          <option>All Status</option>
          <option>Active</option>
          <option>Inactive</option>
        </select>

        <!-- Filter Button -->
        <button class="bg-[#3E6B3B] text-white px-5 py-2 rounded-lg text-xs font-medium hover:bg-[#335930] transition">
          Filter
        </button>
      </div>

      <!-- PRODUCTS TABLE -->
      <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr
              class="border-b border-gray-100 text-[11px] font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/50">
              <th class="py-3 px-4">Product</th>
              <th class="py-3 px-4">Category</th>
              <th class="py-3 px-4">Price</th>
              <th class="py-3 px-4">Stock</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Created At</th>
              <th class="py-3 px-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 text-xs text-gray-700">

            <!-- Row 1 -->
            @foreach ($products as $product)
              <tr class="hover:bg-gray-50/50 transition">
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-3">
                    <img src="{{ $product->image }}"
                      class="w-9 h-9 rounded-md object-cover bg-gray-100 border border-gray-100" alt="Product">
                    <span class="font-medium text-gray-800">{{ $product->name }}</span>
                  </div>
                </td>
                <td class="py-3.5 px-4 text-gray-600">{{ $product->category }}</td>
                <td class="py-3.5 px-4 font-semibold text-gray-800">${{ number_format($product->price, 2) }}</td>
                <td class="py-3.5 px-4 text-gray-600">{{ $product->stock }}</td>
                <td class="py-3.5 px-4">
                  <span
                    class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-green-100 text-green-700">Active</span>
                </td>
                <td class="py-3.5 px-4 text-gray-500">{{ $product->created_at->format('M j, Y') }}</td>
                <td class="py-3.5 px-4">
                  <div class="flex items-center justify-center gap-1.5">
                    <!-- edit Part-->
                    <button onclick="openEditModal(
                                         {{ $product->id }},
                                        '{{ addslashes($product->name) }}',
                                        '{{ addslashes($product->description ?? '') }}',
                                        '{{ $product->price }}',
                                        '{{ $product->stock }}',
                                        '{{ addslashes($product->category ?? '') }}',
                                        '{{ $product->status }}' )"
                      class="w-7 h-7 bg-blue-600 hover:bg-blue-700 text-white rounded-md flex items-center justify-center transition"
                      type="button">
                      <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    </button>
                    <!-- Edit Product Modal -->
                    <div id="editProductModal"
                      class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                      <div class="bg-white w-full max-w-lg mx-4 rounded-2xl shadow-2xl overflow-hidden">
                        <!-- Header -->
                        <div class="flex items-center justify-between p-6 border-b border-gray-100">
                          <div>
                            <h2 class="text-lg font-bold text-gray-900">
                              Edit Product
                            </h2>
                            <p class="text-sm text-gray-500 mt-1">
                              Update your product information.
                            </p>
                          </div>
                          <!-- Close -->
                          <button type="button" onclick="closeEditModal()"
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                            <i data-lucide="x" class="w-5 h-5"></i>
                          </button>
                        </div>
                        <!-- Edit Form -->
                        <form id="editProductForm" method="POST" enctype="multipart/form-data">
                          @csrf
                          @method('PUT')
                          <!-- Form Body -->
                          <div class="p-6 space-y-4">
                            <!-- Product Name -->
                            <div>
                              <label for="edit_name" class="block text-sm font-semibold text-gray-700 mb-1">
                                Product Name
                              </label>
                              <input type="text" id="edit_name" name="name"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500"
                                required>
                            </div>
                            <!-- Description -->
                            <div>
                              <label for="edit_description" class="block text-sm font-semibold text-gray-700 mb-1">
                                Description
                              </label>
                              <textarea id="edit_description" name="description" rows="3"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 resize-none"></textarea>
                            </div>
                            <!-- Price + Stock -->
                            <div class="grid grid-cols-2 gap-4">
                              <!-- Price -->
                              <div>
                                <label for="edit_price" class="block text-sm font-semibold text-gray-700 mb-1">
                                  Price
                                </label>
                                <div class="relative">
                                  <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                                    $
                                  </span>
                                  <input type="number" id="edit_price" name="price" step="0.01" min="0"
                                    class="w-full pl-7 pr-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500"
                                    required>
                                </div>
                              </div>
                              <!-- Stock -->
                              <div>
                                <label for="edit_stock" class="block text-sm font-semibold text-gray-700 mb-1">
                                  Stock
                                </label>
                                <input type="number" id="edit_stock" name="stock" min="0"
                                  class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500"
                                  required>
                              </div>
                            </div>
                            <!-- Category + Status -->
                            <div class="grid grid-cols-2 gap-4">
                              <!-- Category -->
                              <div>
                                <label for="edit_category" class="block text-sm font-semibold text-gray-700 mb-1">
                                  Category
                                </label>
                                <input type="text" id="edit_category" name="category"
                                  class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500">
                              </div>
                              <!-- Status -->
                              <div>
                                <label for="edit_status" class="block text-sm font-semibold text-gray-700 mb-1">
                                  Status
                                </label>
                                <select id="edit_status" name="status"
                                  class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500">
                                  <option value="active">
                                    Active
                                  </option>
                                  <option value="inactive">
                                    Inactive
                                  </option>
                                </select>
                              </div>
                            </div>
                            <!-- Image -->
                            <div>
                              <label for="edit_image" class="block text-sm font-semibold text-gray-700 mb-1">
                                Change Image
                              </label>
                              <input type="file" id="edit_image" name="image" accept="image/*"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                              <p class="text-xs text-gray-400 mt-1">
                                Leave empty to keep the current image.
                              </p>
                            </div>
                          </div>
                          <!-- Footer -->
                          <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <!-- Cancel -->
                            <button type="button" onclick="closeEditModal()"
                              class="px-5 py-2.5 rounded-lg border border-gray-200 bg-white text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">
                              Cancel
                            </button>
                            <!-- Update -->
                            <button type="submit"
                              class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition">
                              Update Product
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                    <!-- Delete Part -->
                    <button type="button" onclick="openDeleteModal(
                                                {{ $product->id }},
                                                '{{ addslashes($product->name) }}'
                                            )" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition">
                      <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
            <!-- Delete Modal -->
            <div id="deleteModal"
              class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
              <div class="bg-white w-full max-w-md mx-4 rounded-2xl shadow-2xl overflow-hidden">
                <!-- Header -->
                <div class="p-6 text-center">
                  <!-- Delete Icon -->
                  <div class="mx-auto w-14 h-14 flex items-center justify-center rounded-full bg-red-100">
                    <i data-lucide="trash-2" class="w-7 h-7 text-red-500"></i>
                  </div>
                  <!-- Title -->
                  <h2 class="mt-4 text-lg font-bold text-gray-900">
                    Delete Product?
                  </h2>
                  <!-- Product Name -->
                  <p id="deleteProductName" class="mt-2 text-sm font-semibold text-gray-700">
                  </p>
                  <p class="mt-2 text-sm text-gray-500">
                    Are you sure you want to delete this product?
                  </p>
                  <p class="mt-1 text-xs text-red-500">
                    This action cannot be undone.
                  </p>
                </div>
                <!-- Buttons -->
                <div class="flex items-center justify-center gap-3 px-6 pb-6">
                  <!-- Cancel -->
                  <button type="button" onclick="closeDeleteModal()"
                    class="px-5 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Cancel
                  </button>
                  <!-- Delete -->
                  <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      class="px-5 py-2.5 rounded-lg bg-red-500 text-white text-sm font-semibold hover:bg-red-600 transition flex items-center gap-2">
                      <i data-lucide="trash-2" class="w-4 h-4"></i>
                      Delete
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </tbody>
        </table>

      </div>

    </main>
  </div>

  <script>
    lucide.createIcons();

    // Delete Modal Functions
    function openDeleteModal(id, name) {

      const modal = document.getElementById('deleteModal');
      const form = document.getElementById('deleteForm');

      modal.classList.remove('hidden');
      modal.classList.add('flex');

      form.action = `/delete-product/${id}`;

    }


    function closeDeleteModal() {

      const modal = document.getElementById('deleteModal');

      modal.classList.remove('flex');
      modal.classList.add('hidden');

    }

    // Edit Modal Functions
    function openEditModal(
      id,
      name,
      description,
      price,
      stock,
      category,
      status
    ) {

      const modal = document.getElementById('editProductModal');

      const form = document.getElementById('editProductForm');


      // Set form action
      form.action = `/product/update/${id}`;


      // Put existing product data into inputs
      document.getElementById('edit_name').value = name;

      document.getElementById('edit_description').value = description;

      document.getElementById('edit_price').value = price;

      document.getElementById('edit_stock').value = stock;

      document.getElementById('edit_category').value = category;

      document.getElementById('edit_status').value = status;


      // Show modal
      modal.classList.remove('hidden');

      modal.classList.add('flex');


      // Prevent background scrolling
      document.body.classList.add('overflow-hidden');

    }


    function closeEditModal() {

      const modal = document.getElementById('editProductModal');

      modal.classList.remove('flex');

      modal.classList.add('hidden');


      // Enable background scrolling
      document.body.classList.remove('overflow-hidden');

    }


    // Close with ESC
    document.addEventListener('keydown', function (event) {

      if (event.key === 'Escape') {

        closeEditModal();

      }

    });


    lucide.createIcons();
  </script>
</body>

</html>