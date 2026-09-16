<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add New Product - PURELIS Skincare</title>

    <!-- Tailwind CSS -->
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

<body class="bg-[#F8FAF9] text-gray-800 antialiased min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#F2F5F3] border-r border-gray-200 flex flex-col justify-between p-4 flex-shrink-0">

        <div>

            <!-- Brand -->
            <div class="flex flex-col items-center py-4 mb-6">

                <div class="flex items-center space-x-1">
                    <i data-lucide="sprout" class="w-6 h-6 text-[#2D5A27]"></i>
                </div>

                <h1 class="text-xl font-bold tracking-widest text-[#2D5A27] mt-1">
                    PURELIS
                </h1>

                <span class="text-[10px] tracking-widest text-gray-500 -mt-1 uppercase">
                    Skincare
                </span>

            </div>


            <!-- Navigation -->
            <nav class="space-y-1">

                <a href="#"
                   class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-200/60 transition">

                    <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i>
                    Dashboard

                </a>


                <a href="#"
                   class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-200/60 transition">

                    <i data-lucide="shopping-cart" class="w-4 h-4 mr-3"></i>
                    Orders

                </a>


                <a href="#"
                   class="flex items-center px-4 py-2.5 text-sm font-medium text-white bg-[#2D5A27] rounded-lg shadow-sm">

                    <i data-lucide="package" class="w-4 h-4 mr-3"></i>
                    Products

                </a>


                <a href="#"
                   class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-200/60 transition">

                    <i data-lucide="users" class="w-4 h-4 mr-3"></i>
                    Customers

                </a>

            </nav>

        </div>


        <!-- Bottom -->
        <div>

            <a href="#"
               class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-200/60 transition">

                <i data-lucide="settings" class="w-4 h-4 mr-3"></i>
                Settings

            </a>

        </div>

    </aside>


    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">


        <!-- Header -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">

            <!-- Search -->
            <div class="relative w-96">

                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">

                    <i data-lucide="search" class="w-4 h-4"></i>

                </span>

                <input
                    type="text"
                    placeholder="Search products, orders, customers..."
                    class="w-full pl-9 pr-4 py-1.5 bg-gray-100/70 border border-transparent rounded-lg text-xs text-gray-700 focus:bg-white focus:border-gray-300 focus:outline-none transition"
                >

            </div>


            <!-- Profile -->
            <div class="flex items-center space-x-5">

                <button
                    type="button"
                    class="relative text-gray-500 hover:text-gray-700"
                >

                    <i data-lucide="bell" class="w-5 h-5"></i>

                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                        3
                    </span>

                </button>


                <div class="flex items-center space-x-2.5 cursor-pointer">

                    <img
                        class="w-8 h-8 rounded-full object-cover"
                        src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80"
                        alt="Admin"
                    >

                    <div class="flex flex-col text-left">

                        <span class="text-xs font-semibold text-gray-800 leading-tight">
                            Admin
                        </span>

                        <span class="text-[10px] text-gray-400">
                            Super Admin
                        </span>

                    </div>

                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>

                </div>

            </div>

        </header>


        <!-- Page Body -->
        <main class="flex-1 overflow-y-auto p-8 bg-[#F8FAF9]">


            <!-- FORM -->
            <form action="{{ route('product.store')  }}" method="POST" enctype="multipart/form-data">

                @csrf


                <!-- Page Header -->
                <div class="mb-6">

                    <div class="flex items-center space-x-2 text-xs text-gray-400 mb-2">

                        <span>
                            Products
                        </span>

                        <i data-lucide="chevron-right" class="w-3 h-3"></i>

                        <span class="text-gray-700 font-medium">
                            Add Product
                        </span>

                    </div>


                    <h2 class="text-2xl font-bold text-gray-900">
                        Add New Product
                    </h2>

                    <p class="text-xs text-gray-500 mt-0.5">
                        Fill in the product information below.
                    </p>

                </div>


                <!-- ========================================== -->
                <!-- ALL VALIDATION ERRORS -->
                <!-- ========================================== -->

                @if ($errors->any())

                                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">

                        <div class="flex items-start">

                            <i
                                data-lucide="circle-alert"
                                class="w-5 h-5 text-red-500 mr-3 flex-shrink-0"
                            ></i>

                            <div>

                                <h3 class="text-sm font-semibold text-red-700">
                                    Please fix the following errors:
                                </h3>

                                <ul class="mt-2 list-disc list-inside text-xs text-red-600 space-y-1">

                                    @foreach ($errors->all() as $error)

                                        <li>
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    </div>

                @endif


                <!-- Form Card -->
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">

                    <div class="grid grid-cols-12 gap-8">


                        <!-- ========================================== -->
                        <!-- LEFT COLUMN -->
                        <!-- ========================================== -->

                        <div class="col-span-7 space-y-5">


                            <!-- Product Name -->
                            <div>

                                <label
                                    for="name"
                                    class="block text-xs font-semibold text-gray-700 mb-1"
                                >
                                    Product Name
                                    <span class="text-red-500">*</span>
                                </label>


                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. Calming Green Tea Face Wash"

                                    class="w-full px-3 py-2 border rounded-lg text-xs placeholder-gray-400 focus:outline-none focus:border-emerald-600
                                    @error('name')
                                        border-red-500 bg-red-50
                                    @else
                                        border-gray-200
                                    @enderror"
                                >


                                @error('name')

                                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                        <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                        {{ $message }}

                                    </p>

                                @enderror

                            </div>


                            <!-- Description -->
                            <div>

                                <label
                                    for="description"
                                    class="block text-xs font-semibold text-gray-700 mb-1"
                                >
                                    Description
                                </label>


                                <div
                                    class="border rounded-lg overflow-hidden
                                    @error('description')
                                        border-red-500
                                    @else
                                        border-gray-200
                                    @enderror"
                                >

                                    <!-- Toolbar -->
                                    <div class="flex items-center space-x-3 px-3 py-2 bg-white border-b border-gray-100 text-gray-600 text-xs">

                                        <button type="button" class="hover:text-black font-bold">
                                            B
                                        </button>

                                        <button type="button" class="hover:text-black italic">
                                            I
                                        </button>

                                        <button type="button" class="hover:text-black underline">
                                            U
                                        </button>

                                        <button type="button" class="hover:text-black line-through">
                                            S
                                        </button>

                                        <div class="h-4 w-px bg-gray-200"></div>

                                        <button type="button" class="hover:text-black">
                                            <i data-lucide="list" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <button type="button" class="hover:text-black">
                                            <i data-lucide="list-ordered" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <div class="h-4 w-px bg-gray-200"></div>

                                        <button type="button" class="hover:text-black">
                                            <i data-lucide="link" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <button type="button" class="hover:text-black">
                                            <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                        </button>

                                    </div>


                                    <!-- Textarea -->
                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="4"
                                        placeholder="Write product description here..."
                                        class="w-full p-3 text-xs placeholder-gray-400 focus:outline-none resize-none"
                                    >{{ old('description') }}</textarea>

                                </div>


                                @error('description')

                                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                        <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                        {{ $message }}

                                    </p>

                                @enderror

                            </div>


                            <!-- Category / Price / Stock -->
                            <div class="grid grid-cols-3 gap-4">


                                <!-- Category -->
                                <div>

                                    <label
                                        for="category"
                                        class="block text-xs font-semibold text-gray-700 mb-1"
                                    >
                                        Category
                                    </label>


                                    <div class="relative">

                                        <select
                                            id="category"
                                            name="category"

                                            class="w-full appearance-none px-3 py-2 border rounded-lg text-xs bg-white focus:outline-none focus:border-emerald-600 pr-8
                                            @error('category')
                                                border-red-500
                                            @else
                                                border-gray-200
                                            @enderror"
                                        >

                                            <option value="">
                                                Select category
                                            </option>

                                            <option
                                                value="Skincare"
                                                {{ old('category') == 'Skincare' ? 'selected' : '' }}
                                            >
                                                Skincare
                                            </option>

                                        </select>


                                        <i
                                            data-lucide="chevron-down"
                                            class="w-3.5 h-3.5 text-gray-400 absolute right-2.5 top-2.5 pointer-events-none"
                                        ></i>

                                    </div>


                                    @error('category')

                                        <p class="text-red-500 text-xs mt-1">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>


                                <!-- Price -->
                                <div>

                                    <label
                                        for="price"
                                        class="block text-xs font-semibold text-gray-700 mb-1"
                                    >
                                        Price
                                        <span class="text-red-500">*</span>
                                    </label>


                                    <div class="relative">

                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-gray-500">
                                            $
                                        </span>


                                        <input
                                            type="number"
                                            id="price"
                                            name="price"
                                            value="{{ old('price', '0.00') }}"
                                            min="0"
                                            step="0.01"

                                            class="w-full pl-7 pr-3 py-2 border rounded-lg text-xs text-gray-700 focus:outline-none focus:border-emerald-600
                                            @error('price')
                                                border-red-500 bg-red-50
                                            @else
                                                border-gray-200
                                            @enderror"
                                        >

                                    </div>


                                    @error('price')

                                        <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                            <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                            {{ $message }}

                                        </p>

                                    @enderror

                                </div>


                                <!-- Stock -->
                                <div>

                                    <label
                                        for="stock"
                                        class="block text-xs font-semibold text-gray-700 mb-1"
                                    >
                                        Stock Quantity
                                        <span class="text-red-500">*</span>
                                    </label>


                                    <input
                                        type="number"
                                        id="stock"
                                        name="stock"
                                        value="{{ old('stock', 0) }}"
                                        min="0"

                                        class="w-full px-3 py-2 border rounded-lg text-xs text-gray-700 focus:outline-none focus:border-emerald-600
                                        @error('stock')
                                            border-red-500 bg-red-50
                                        @else
                                            border-gray-200
                                        @enderror"
                                    >


                                    @error('stock')

                                        <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                            <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                            {{ $message }}

                                        </p>

                                    @enderror

                                </div>

                            </div>


                            <!-- Status -->
                            <div class="w-1/3">

                                <label
                                    for="status"
                                    class="block text-xs font-semibold text-gray-700 mb-1"
                                >
                                    Status
                                    <span class="text-red-500">*</span>
                                </label>


                                <div class="relative">

                                    <select
                                        id="status"
                                        name="status"

                                        class="w-full appearance-none px-3 py-2 border rounded-lg text-xs text-gray-700 bg-white focus:outline-none focus:border-emerald-600 pr-8
                                        @error('status')
                                            border-red-500
                                        @else
                                            border-gray-200
                                        @enderror"
                                    >

                                        <option
                                            value="active"
                                            {{ old('status', 'active') == 'active' ? 'selected' : '' }}
                                        >
                                            Active
                                        </option>

                                        <option
                                            value="inactive"
                                            {{ old('status') == 'inactive' ? 'selected' : '' }}
                                        >
                                            Inactive
                                        </option>

                                    </select>


                                    <i
                                        data-lucide="chevron-down"
                                        class="w-3.5 h-3.5 text-gray-400 absolute right-2.5 top-2.5 pointer-events-none"
                                    ></i>

                                </div>


                                @error('status')

                                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                        <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                        {{ $message }}

                                    </p>

                                @enderror

                            </div>


                            <!-- Product Features -->
                            <div>

                                <label
                                    for="features"
                                    class="block text-xs font-semibold text-gray-700 mb-1"
                                >
                                    Product Features

                                    <span class="text-gray-400 font-normal">
                                        (Optional)
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    id="features"
                                    name="features"
                                    value="{{ old('features') }}"
                                    placeholder="e.g. Natural ingredients, Cruelty free..."

                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs placeholder-gray-400 focus:outline-none focus:border-emerald-600"
                                >

                            </div>

                        </div>


                        <!-- ========================================== -->
                        <!-- RIGHT COLUMN -->
                        <!-- ========================================== -->

                        <div class="col-span-5 space-y-4">


                            <label class="block text-xs font-semibold text-gray-700">
                                Product Images
                            </label>


                            <!-- Tabs -->
                            <div class="grid grid-cols-2 gap-1 bg-gray-100 p-1 rounded-lg border border-gray-200 text-xs font-medium text-gray-600">

                                <button
                                    type="button"
                                    class="flex items-center justify-center space-x-1.5 py-1.5 bg-[#CBE0CE] text-[#1E3F1A] font-semibold rounded-md shadow-xs"
                                >

                                    <i data-lucide="image" class="w-3.5 h-3.5"></i>

                                    <span>
                                        Upload Images
                                    </span>

                                </button>


                                <button
                                    type="button"
                                    class="flex items-center justify-center space-x-1.5 py-1.5 hover:text-gray-900 transition"
                                >

                                    <i data-lucide="link" class="w-3.5 h-3.5"></i>

                                    <span>
                                        Image URL
                                    </span>

                                </button>

                            </div>


                            <!-- Upload Area -->
                            <label
                                for="image"
                                class="border border-dashed rounded-xl p-6 text-center flex flex-col items-center justify-center bg-gray-50/30 hover:bg-gray-50 transition cursor-pointer h-44

                                @error('image')
                                    border-red-500 bg-red-50
                                @else
                                    border-gray-300
                                @enderror"
                            >

                                <div class="mb-2 text-gray-400">

                                    <i
                                        data-lucide="image-plus"
                                        class="w-8 h-8 stroke-1"
                                    ></i>

                                </div>


                                <p class="text-xs text-gray-600 font-medium">
                                    Click to upload image or drag and drop
                                </p>


                                <span class="text-[10px] text-gray-400 mt-1">
                                    PNG, JPG, JPEG (Max 2MB)
                                </span>


                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.gif"
                                    class="hidden"
                                >

                            </label>


                            @error('image')

                                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">

                                    <i data-lucide="circle-alert" class="w-3 h-3"></i>

                                    {{ $message }}

                                </p>

                            @enderror


                            <!-- OR -->
                            <div class="relative flex py-1 items-center">

                                <div class="flex-grow border-t border-gray-200"></div>

                                <span class="flex-shrink mx-3 text-[10px] text-gray-400 font-semibold tracking-wider">
                                    OR
                                </span>

                                <div class="flex-grow border-t border-gray-200"></div>

                            </div>


                            <!-- Image URL -->
                            <div class="flex items-center space-x-2">

                                <div class="relative flex-1">

                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">

                                        <i data-lucide="link" class="w-3.5 h-3.5"></i>

                                    </span>


                                    <input
                                        type="text"
                                        id="image-url"
                                        name="image_url"
                                        value="{{ old('image_url') }}"
                                        placeholder="Paste image URL here..."

                                        class="w-full pl-8 pr-3 py-2 border border-gray-200 rounded-lg text-xs placeholder-gray-400 focus:outline-none focus:border-emerald-600"
                                    >

                                </div>


                                <button
                                    type="button"
                                    class="px-4 py-2 bg-[#2D5A27] text-white rounded-lg text-xs font-semibold hover:bg-[#23471f] transition"
                                >
                                    Add
                                </button>

                            </div>


                            <!-- Preview -->
                            <div class="flex items-center space-x-3 pt-2">

                                <div class="w-16 h-16 rounded-lg border border-gray-200 bg-gray-50 relative flex items-center justify-center overflow-hidden">

                                    <img
                                        src="https://images.unsplash.com/photo-1556228720-195a672e8a03?w=150&auto=format&fit=crop&q=80"
                                        class="w-full h-full object-cover rounded-lg"
                                        alt="Thumbnail"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- ========================================== -->
                    <!-- BUTTONS -->
                    <!-- ========================================== -->

                    <div class="flex justify-end space-x-3 mt-8 pt-4 border-t border-gray-100">

                        <button
                            type="button"
                            onclick="window.history.back()"
                            class="px-5 py-2 border border-gray-200 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-50 transition"
                        >
                            Cancel
                        </button>


                        <button
                            type="submit"
                            class="px-5 py-2 bg-[#2D5A27] text-white rounded-lg text-xs font-semibold hover:bg-[#23471f] shadow-sm transition"
                        >
                            Save Product
                        </button>

                    </div>

                </div>

            </form>
        </main>
    </div>
    <!-- Lucide -->
    <script>
        lucide.createIcons();
    </script>

</body>

</html>