<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CeraVe Hydrating Sunscreen | Purelis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');

        :root {
            --ink: #152333;
            --forest: #1d503b;
            --paper: #f5f7f1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: 'Manrope', sans-serif;
        }

        .product-stage {
            background-image: linear-gradient(90deg, rgba(231, 238, 224, .16), rgba(231, 238, 224, .04)), url('/images/skincare-offer.png');
            background-position: center;
            background-size: cover;
        }

        .service-strip {
            background: rgba(237, 243, 235, .88);
        }

        .soft-panel {
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(221, 229, 220, .7);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            background: var(--forest);
            bottom: -8px;
            content: '';
            height: 1px;
            left: 0;
            position: absolute;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .2s ease;
            width: 100%;
        }

        .nav-link:hover::after {
            transform: scaleX(1);
        }

        @media (max-width: 767px) {
            .product-stage {
                min-height: 340px;
            }
        }
    </style>
</head>

<body class="antialiased">
    <div class="bg-[#1d4a35] px-4 py-1.5 text-center text-[10px] font-semibold tracking-wide text-white">Free shipping
        on orders over ₹499 <span class="mx-2 text-white/50">|</span> Use code: PURE20 for 20% OFF<div
            class="absolute right-5 top-1.5 hidden gap-2 md:flex"><span
                class="h-3.5 w-3.5 rounded-full border border-white/70"></span><span
                class="h-3.5 w-3.5 rounded-full border border-white/70"></span><span
                class="h-3.5 w-3.5 rounded-full border border-white/70"></span></div>
    </div>

    <header class="border-b border-[#dce4dc] bg-[#fafbf8]">
        <div class="mx-auto flex h-[66px] max-w-[1100px] items-center justify-between px-5"><a href="#"
                class="flex items-center gap-3"><span
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[#244f3b] text-[#244f3b]"><i
                        data-lucide="leaf" class="h-5 w-5"></i></span><span class="leading-none"><strong
                        class="block text-[23px] font-extrabold tracking-[-.08em] text-[#24352d]">PURELIS</strong><small
                        class="mt-1 block text-[8px] tracking-[.35em] text-[#718077]">SKINCARE</small></span></a>
            <nav class="hidden items-center gap-7 text-[10px] font-bold uppercase tracking-wide text-[#304039] lg:flex">
                <a href="#" class="nav-link">Home</a><a href="#" class="nav-link">Shop <span
                        class="text-[8px]">▼</span></a><a href="#" class="nav-link">Collections <span
                        class="text-[8px]">▼</span></a><a href="#" class="nav-link">About us</a><a href="#"
                    class="nav-link">Blog</a><a href="#" class="nav-link">Contact</a>
            </nav>
            <div class="flex items-center gap-2.5 text-[#244437]"><button aria-label="Search"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-[#cdd9d0] bg-white"><i
                        data-lucide="search" class="h-4 w-4"></i></button><button aria-label="Shopping bag"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-[#cdd9d0] bg-white"><i
                        data-lucide="shopping-bag" class="h-4 w-4"></i></button><button aria-label="Account"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-[#cdd9d0] bg-white"><i
                        data-lucide="user-round" class="h-4 w-4"></i></button></div>
        </div>
    </header>

    <main class="mx-auto max-w-[1100px] px-5 pb-12">
        <div class="flex items-center gap-3 py-3 text-[10px] text-[#76807d]"><span>Home</span><i
                data-lucide="chevron-right" class="h-3 w-3"></i><span>Shop</span><i data-lucide="chevron-right"
                class="h-3 w-3"></i><span>Sunscreen</span><i data-lucide="chevron-right" class="h-3 w-3"></i><strong
                class="font-medium text-[#52605c]">Cerave Hydrating Sunscreen</strong></div>
        <section class="grid gap-8 lg:grid-cols-[1.08fr_.92fr]">

            {{-- Product Image --}}
            <div
                class="product-stage min-h-[300px] overflow-hidden rounded-[10px] shadow-[0_14px_30px_rgba(46,68,48,.08)] bg-white">

                <img src="{{ $products->image }}" alt="{{ $products->name }}"
                    class="w-full h-full min-h-[420px] object-cover">

            </div>


            {{-- Product Information --}}
            <div class="flex flex-col justify-center py-1 lg:pl-1">

                {{-- Category --}}
                <span
                    class="mb-2 w-fit rounded-full bg-[#e3ede2] px-3 py-1 text-[9px] font-bold uppercase tracking-wide text-[#47705a]">

                    {{ $products->category->name ?? 'Uncategorized' }}

                </span>


                {{-- Product Name --}}
                <h1 class="text-[25px] font-extrabold leading-tight tracking-[-.04em] text-[#162638] sm:text-[28px]">

                    {{ $products->name }}

                </h1>


                {{-- Price + Stock --}}
                <div class="mt-2 flex items-center gap-3">

                    <strong class="text-[24px] font-extrabold text-[#172536]">

                        ${{ number_format($products->price, 2) }}

                    </strong>


                    @if($products->stock > 0)

                        <span class="rounded-full bg-[#e2eee3] px-2.5 py-1 text-[10px] font-bold text-[#2f6847]">

                            ● In Stock ({{ $products->stock }})

                        </span>

                    @else

                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-600">

                            ● Out of Stock

                        </span>

                    @endif

                </div>


                {{-- Description --}}
                <p class="mt-3 max-w-[500px] text-[12px] leading-[1.65] text-[#6a7678]">

                    {{ $products->description }}

                </p>


                <div class="my-2 border-t border-[#dce4dc]"></div>


                {{-- Product Information --}}
                <dl class="grid max-w-[300px] grid-cols-[74px_1fr] gap-y-1 text-[11px]">

                    <dt class="font-bold">
                        Category
                    </dt>

                    <dd class="text-[#71807d]">
                        : &nbsp; {{ $products->category->name ?? 'Uncategorized' }}
                    </dd>


                    <dt class="font-bold">
                        Stock
                    </dt>

                    <dd class="text-[#71807d]">
                        : &nbsp; {{ $products->stock }}
                    </dd>


                    <dt class="font-bold">
                        SKU
                    </dt>

                    <dd class="text-[#71807d]">
                        : &nbsp; PLS-{{ str_pad($products->id, 4, '0', STR_PAD_LEFT) }}
                    </dd>

                </dl>


                {{-- Quantity --}}
                <span class="mt-2 text-[11px] font-bold">
                    Quantity
                </span>


                <div
                    class="mt-1 flex h-8 w-[110px] items-center overflow-hidden rounded-md border border-[#cfdcd2] bg-white text-xs">

                    <button type="button" onclick="changeQuantity(-1)"
                        class="flex h-full w-9 items-center justify-center text-lg hover:bg-[#edf4ed]">

                        −

                    </button>


                    <span id="quantity" class="flex-1 text-center">

                        1

                    </span>


                    <button type="button" onclick="changeQuantity(1)"
                        class="flex h-full w-9 items-center justify-center text-lg hover:bg-[#edf4ed]">

                        +

                    </button>

                </div>


                {{-- Buttons --}}
                <div class="mt-2 grid max-w-[420px] grid-cols-2 gap-2">

                    <button type="button"
                        class="flex h-9 items-center justify-center gap-2 rounded-md bg-[#20523c] text-[10px] font-bold uppercase tracking-wide text-white hover:bg-[#173d2d]">

                        <i data-lucide="shopping-cart" class="h-4 w-4">
                        </i>

                        Add to cart

                    </button>


                    <button type="button"
                        class="rounded-md border border-[#20523c] text-[10px] font-bold uppercase tracking-wide text-[#244437] hover:bg-[#edf4ed]">

                        Buy now

                    </button>

                </div>


                {{-- Wishlist / Share --}}
                <div class="mt-3 flex gap-7 text-[10px] text-[#4b5b5a]">

                    <button type="button" class="flex items-center gap-2">

                        <i data-lucide="heart" class="h-4 w-4">
                        </i>

                        Add to Wishlist

                    </button>


                    <button type="button" class="flex items-center gap-2">

                        <i data-lucide="share-2" class="h-4 w-4">
                        </i>

                        Share Product

                    </button>

                </div>

            </div>

        </section>
        <section
            class="service-strip mt-4 grid grid-cols-2 divide-x divide-y divide-[#d4ded5] rounded-xl border border-[#dce7dd] px-3 py-3 md:grid-cols-4 md:divide-y-0">
            <div class="flex items-center gap-3 px-3 py-1.5"><i data-lucide="truck"
                    class="h-6 w-6 text-[#183f31]"></i><span><b class="block text-[10px]">Free Shipping</b><small
                        class="text-[10px] text-[#77847f]">On orders over ₹499</small></span></div>
            <div class="flex items-center gap-3 px-3 py-1.5"><i data-lucide="undo-2"
                    class="h-6 w-6 text-[#183f31]"></i><span><b class="block text-[10px]">Easy Returns</b><small
                        class="text-[10px] text-[#77847f]">Within 7 days</small></span></div>
            <div class="flex items-center gap-3 px-3 py-1.5"><i data-lucide="shield-check"
                    class="h-6 w-6 text-[#183f31]"></i><span><b class="block text-[10px]">Secure Payment</b><small
                        class="text-[10px] text-[#77847f]">100% protected</small></span></div>
            <div class="flex items-center gap-3 px-3 py-1.5"><i data-lucide="leaf"
                    class="h-6 w-6 text-[#183f31]"></i><span><b class="block text-[10px]">Authentic Products</b><small
                        class="text-[10px] text-[#77847f]">Original & quality guaranteed</small></span></div>
        </section>

        <section class="mt-3 grid gap-3 lg:grid-cols-[1.4fr_.9fr]">
            <div class="soft-panel rounded-lg px-4 py-3">
                <div class="flex gap-7 border-b border-[#dfe6df] text-[10px] font-semibold text-[#66726f]"><button
                        onclick="showTab('description', this)"
                        class="tab border-b-2 border-[#20523c] pb-2 text-[#244437]">Description</button><button
                        onclick="showTab('use', this)" class="tab pb-2">How to Use</button><button
                        onclick="showTab('ingredients', this)" class="tab pb-2">Ingredients</button></div>
                <p id="tabContent" class="mt-3 text-[11px] leading-[1.7] text-[#697578]">CeraVe Hydrating Sunscreen is a
                    lightweight, non-greasy sunscreen formulated with essential ceramides and niacinamide. It provides
                    broad-spectrum SPF 50 protection against UVA/UVB rays, helps maintain the skin's natural barrier,
                    and leaves your skin hydrated and smooth. Suitable for daily use and all skin types, including
                    sensitive skin.</p>
            </div>
            <div class="soft-panel rounded-lg px-4 py-3">
                <h2 class="text-[12px] font-bold text-[#315344]">Key Benefits</h2>
                <div class="mt-2 grid grid-cols-4 divide-x divide-[#e1e8e1] text-center">
                    <div class="px-1"><span
                            class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#edf3eb]"><i
                                data-lucide="sun" class="h-4 w-4 text-[#284b38]"></i></span><small
                            class="mt-1 block text-[9px] leading-tight">Broad Spectrum<br>SPF 50</small></div>
                    <div class="px-1"><span
                            class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#edf3eb]"><i
                                data-lucide="droplet" class="h-4 w-4 text-[#284b38]"></i></span><small
                            class="mt-1 block text-[9px] leading-tight">Hydrates<br>Skin</small></div>
                    <div class="px-1"><span
                            class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#edf3eb]"><i
                                data-lucide="shield" class="h-4 w-4 text-[#284b38]"></i></span><small
                            class="mt-1 block text-[9px] leading-tight">Protects<br>Skin Barrier</small></div>
                    <div class="px-1"><span
                            class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#edf3eb]"><i
                                data-lucide="feather" class="h-4 w-4 text-[#284b38]"></i></span><small
                            class="mt-1 block text-[9px] leading-tight">Non-Greasy<br>Formula</small></div>
                </div>
            </div>
        </section>
    </main>
    <script>
        let quantity = 1;

        function changeQuantity(amount) {
            quantity += amount;

            if (quantity < 1) {
                quantity = 1;
            }

            @if($products->stock > 0)
                if (quantity > {{ $products->stock }}) {
                    quantity = {{ $products->stock }};
                }
            @endif

            document.getElementById('quantity').textContent = quantity;
        }
    </script>
    <script>
        lucide.createIcons();
        function changeQuantity(amount) { const quantity = document.getElementById('quantity'); quantity.textContent = Math.max(1, Number(quantity.textContent) + amount); }
        function showTab(tab, button) { const content = { description: "CeraVe Hydrating Sunscreen is a lightweight, non-greasy sunscreen formulated with essential ceramides and niacinamide. It provides broad-spectrum SPF 50 protection against UVA/UVB rays, helps maintain the skin's natural barrier, and leaves your skin hydrated and smooth.", use: 'Apply generously 15 minutes before sun exposure. Reapply at least every two hours, after swimming, sweating, or towel drying.', ingredients: 'Ceramides, niacinamide, hyaluronic acid, broad-spectrum SPF 50 filters, and skin-conditioning ingredients.' }; document.getElementById('tabContent').textContent = content[tab]; document.querySelectorAll('.tab').forEach((item) => item.classList.remove('border-b-2', 'border-[#20523c]', 'text-[#244437]')); button.classList.add('border-b-2', 'border-[#20523c]', 'text-[#244437]'); }
    </script>
</body>

</html>