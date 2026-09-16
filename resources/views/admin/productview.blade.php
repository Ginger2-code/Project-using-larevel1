<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PURELIS Skincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/6937871bb9.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');

            menu.classList.toggle('hidden');
        }

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            const menu = document.getElementById('userMenu');
            const button = event.target.closest('button');

            if (!event.target.closest('#userMenu') &&
                !event.target.closest('[onclick="toggleUserMenu()"]')) {
                menu.classList.add('hidden');
            }
        });
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Manrope', sans-serif;
            background: #f4f5f0;
        }

        .hero-grad {
            background: linear-gradient(135deg, #dfe8d8 0%, #dce4d4 35%, #d7dfce 100%);
        }

        .leaf-shadow {
            box-shadow: 0 40px 60px rgba(50, 72, 46, 0.12);
        }

        .bottle {
            position: relative;
            width: 88px;
            height: 154px;
            border-radius: 20px 20px 18px 18px;
            background: linear-gradient(180deg, #f0efe8 0%, #d9e1d1 100%);
            border: 1px solid rgba(92, 107, 89, 0.18);
            box-shadow: 0 16px 24px rgba(53, 68, 49, 0.12);
        }

        .bottle::before {
            content: "";
            position: absolute;
            top: -34px;
            left: 50%;
            transform: translateX(-50%);
            width: 48px;
            height: 38px;
            border-radius: 14px 14px 10px 10px;
            background: linear-gradient(180deg, #e2e2dc 0%, #c9cabf 100%);
            border: 1px solid rgba(92, 107, 89, 0.20);
        }

        .bottle::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 14px;
            transform: translateX(-50%);
            width: 36px;
            height: 4px;
            border-radius: 999px;
            background: rgba(67, 80, 66, 0.3);
        }

        .bottle-small {
            position: relative;
            width: 70px;
            height: 120px;
            border-radius: 18px 18px 16px 16px;
            background: linear-gradient(180deg, #f4efe7 0%, #dfe5cc 100%);
            border: 1px solid rgba(92, 107, 89, 0.18);
            box-shadow: 0 12px 22px rgba(53, 68, 49, 0.10);
        }

        .bottle-small::before {
            content: "";
            position: absolute;
            top: -26px;
            left: 50%;
            transform: translateX(-50%);
            width: 38px;
            height: 30px;
            border-radius: 10px 10px 8px 8px;
            background: linear-gradient(180deg, #e7e5df 0%, #c9ccbe 100%);
            border: 1px solid rgba(92, 107, 89, 0.18);
        }

        .bottle-small::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 12px;
            transform: translateX(-50%);
            width: 26px;
            height: 4px;
            border-radius: 999px;
            background: rgba(67, 80, 66, 0.3);
        }

        .bottle-label {
            position: absolute;
            left: 50%;
            top: 52%;
            transform: translate(-50%, -50%);
            width: 58%;
            height: 22%;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(2px);
        }

        .bottle-label span {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 0.12em;
            color: rgba(24, 34, 24, 0.75);
        }

        .product-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.05) 100%);
        }
    </style>
</head>

<body class="text-slate-700">
    <div class="min-h-screen bg-[#f4f5f0]">
        <div class="bg-[#1d3d2a] text-white text-center text-[11px] font-medium py-2 tracking-wide">
            Free shipping on orders over ₹499 | Use code: PURE20 for 20% OFF
            <div class="absolute right-6 top-2 hidden md:flex items-center gap-2 text-[10px]">
                <span class="rounded-full border border-white/30 p-1"><i data-lucide="facebook"
                        class="w-3 h-3"></i></span>
                <span class="rounded-full border border-white/30 p-1"><i data-lucide="instagram"
                        class="w-3 h-3"></i></span>
                <span class="rounded-full border border-white/30 p-1"><i data-lucide="shopping-bag"
                        class="w-3 h-3"></i></span>
            </div>
        </div>

        <header class="bg-[#fafaf7] border-b border-slate-200">
            <div class="max-w-[1220px] mx-auto px-4">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full border border-[#2f3b2d] flex items-center justify-center">
                                <i data-lucide="leaf" class="w-5 h-5 text-[#2f3b2d]"></i>
                            </div>
                            <div class="leading-none">
                                <div class="text-[30px] font-extrabold tracking-[-0.08em] text-[#2d342f]">PURELIS</div>
                                <div class="text-[9px] tracking-[0.32em] text-slate-500 mt-1">SKINCARE</div>
                            </div>
                        </div>
                    </div>

                    <nav
                        class="hidden lg:flex items-center gap-8 text-[11px] font-semibold tracking-[0.15em] uppercase text-slate-700">
                        <a href="#" class="hover:text-[#2f5d39]">Home</a>
                        <a href="#" class="hover:text-[#2f5d39]">Shop</a>
                        <a href="#" class="hover:text-[#2f5d39]">Collections</a>
                        <a href="#" class="hover:text-[#2f5d39]">About us</a>
                        <a href="#" class="hover:text-[#2f5d39]">Blog</a>
                        <a href="#" class="hover:text-[#2f5d39]">Contact</a>
                        <!-- @if($role == 1)
                            <a class="hover:text-[#2f5d39]" href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        @endif -->
                        <!-- <a href="{{ route('logout') }}" class="hover:text-[#2f5d39]">Log out</a> -->

                    </nav>

                    <div class="flex items-center gap-4 text-slate-700">
                        <button class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="search"
                                class="w-4 h-4"></i></button>
                        <button class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="shopping-bag"
                                class="w-4 h-4"></i></button>
                        <button class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="heart"
                                class="w-4 h-4"></i></button>
                        <!-- <button class="p-2 hover:bg-slate-100 rounded-full"><i
                                class="fa-solid fa-circle-user"></i></button> -->
                        <!-- User Menu -->
                        <div class="relative">
                            <button type="button" onclick="toggleUserMenu()"
                                class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </button>

                            <!-- Dropdown -->
                            <div id="userMenu"
                                class="hidden absolute right-0 top-12 w-48 bg-white rounded-xl border border-slate-200 shadow-lg z-50">

                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ Auth::user()->name }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ Auth::user()->email }}
                                    </p>
                                </div>

                                <div class="p-2">

                                    @if($role == 1)
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-slate-700 hover:bg-slate-100">
                                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                            Dashboard
                                        </a>
                                    @endif

                                    <!-- Logout -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <button type="submit"
                                            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50">
                                            <i data-lucide="log-out" class="w-4 h-4"></i>
                                            Logout
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-[1220px] mx-auto px-4 pb-10">
            <section
                class="relative mt-4 min-h-[520px] overflow-hidden rounded-b-[36px] bg-cover bg-center bg-no-repeat"
                style="background-image: url('{{ asset('images/skincare-hero.png') }}');">

                {{-- Optional overlay to make text easier to read --}}
                <div class="absolute inset-0 bg-white/5"></div>

                {{-- Content --}}
                <div class="relative z-10 flex min-h-[520px] items-center">

                    <div class="px-8 py-10 lg:px-12 xl:px-16">

                        <div class="max-w-[580px]">

                            {{-- Heading --}}
                            <h1 class="text-[38px] font-extrabold leading-[0.96] tracking-[-0.06em] text-[#173d2d]
                           md:text-[52px]
                           lg:text-[62px]">
                                NATURALLY PURE.<br>

                                <span class="text-[#183d2f]">
                                    BEAUTIFULLY YOU.
                                </span>
                            </h1>

                            {{-- Description --}}
                            <p class="mt-7 max-w-[470px] text-[18px] leading-[1.6] text-slate-600">
                                Clean, effective & cruelty-free skincare enriched with
                                nature's finest ingredients.
                            </p>

                            {{-- Button --}}
                            <a href="#products" class="mt-8 inline-flex items-center justify-center
                           rounded-md bg-[#1c4d33]
                           px-6 py-3
                           text-[11px] font-bold uppercase
                           tracking-[0.2em] text-white
                           shadow-lg shadow-[#1c4d33]/20
                           transition hover:bg-[#153d28]">
                                Shop Now
                            </a>

                        </div>

                    </div>

                </div>

            </section>

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                <div class="bg-[#f7f5f0] border border-[#dfe4d8] rounded-[18px] px-4 py-4 flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#edf3eb] flex items-center justify-center text-[#2f5d39]"><i
                            data-lucide="flask-conical" class="w-5 h-5"></i></div>
                    <div>
                        <div class="text-[16px] font-semibold text-[#1f2c26]">Natural Ingredients</div>
                        <div class="text-[11px] text-slate-500">Safe &amp; toxin-free</div>
                    </div>
                </div>

                <div class="bg-[#f7f5f0] border border-[#dfe4d8] rounded-[18px] px-4 py-4 flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#edf3eb] flex items-center justify-center text-[#2f5d39]"><i
                            data-lucide="shield-check" class="w-5 h-5"></i></div>
                    <div>
                        <div class="text-[16px] font-semibold text-[#1f2c26]">Clinically Tested</div>
                        <div class="text-[11px] text-slate-500">Dermatologically proven</div>
                    </div>
                </div>

                <div class="bg-[#f7f5f0] border border-[#dfe4d8] rounded-[18px] px-4 py-4 flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#edf3eb] flex items-center justify-center text-[#2f5d39]"><i
                            data-lucide="heart" class="w-5 h-5"></i></div>
                    <div>
                        <div class="text-[16px] font-semibold text-[#1f2c26]">Cruelty Free</div>
                        <div class="text-[11px] text-slate-500">We never test on animals</div>
                    </div>
                </div>

                <div class="bg-[#f7f5f0] border border-[#dfe4d8] rounded-[18px] px-4 py-4 flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#edf3eb] flex items-center justify-center text-[#2f5d39]"><i
                            data-lucide="droplets" class="w-5 h-5"></i></div>
                    <div>
                        <div class="text-[16px] font-semibold text-[#1f2c26]">For All Skin Types</div>
                        <div class="text-[11px] text-slate-500">Gentle &amp; effective care</div>
                    </div>
                </div>
            </section>

            <section class="mt-10">
                <div
                    class="text-center text-[28px] md:text-[34px] font-extrabold tracking-[-0.04em] text-[#1e2a22] uppercase">
                    Shop by category</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mt-6">
                    @foreach ($categories as $category)

                        <div class="bg-[#edf2ea] rounded-[20px] p-3 overflow-hidden border border-[#dfe7dc] cursor-pointer">

                            <div class="h-[190px] flex items-center justify-center relative">

                                <div
                                    class="absolute left-1/2 top-0 -translate-x-1/2 w-20 h-20 rounded-full bg-[#cdddba]/60 blur-xl">
                                </div>

                                <img src="{{ $category->image }}" alt="{{ $category->name }}"
                                    class="w-full h-full object-cover rounded-[16px]">

                            </div>

                            <div class="text-center mt-2 text-[11px] font-bold tracking-[0.18em] uppercase text-slate-600">
                                {{ $category->name }}
                            </div>

                        </div>

                    @endforeach
                </div>
            </section>

            <!-- <section class="mt-10 bg-[#dfe8d8] rounded-[30px] overflow-hidden border border-[#d2ded0]">
                <div class="grid lg:grid-cols-[0.9fr_1.1fr] items-center gap-4 p-8">
                    <div class="px-2 py-4">
                        <div class="text-[18px] font-semibold uppercase tracking-[0.12em] text-[#173d2d]">Good for your
                            skin.<br>Good for the planet.</div>
                        <div
                            class="mt-3 text-[52px] md:text-[64px] leading-[0.92] font-extrabold tracking-[-0.06em] text-[#1c3a2b]">
                            Up to 25% Off<br>
                            Sitewide
                        </div>
                        <button
                            class="mt-8 inline-flex items-center justify-center rounded-md bg-[#1c4d33] px-6 py-3 text-[11px] font-bold tracking-[0.2em] uppercase text-white">
                            Explore offers
                        </button>

                        <div class="mt-7 flex flex-wrap items-center gap-4 text-[13px] text-slate-700">
                            <div class="inline-flex items-center gap-2"><span
                                    class="w-2 h-2 rounded-full bg-[#1c4d33]"></span> Clean beauty</div>
                            <div class="inline-flex items-center gap-2"><span
                                    class="w-2 h-2 rounded-full bg-[#1c4d33]"></span> Sustainable</div>
                            <div class="inline-flex items-center gap-2"><span
                                    class="w-2 h-2 rounded-full bg-[#1c4d33]"></span> Eco-Friendly Packaging</div>
                        </div>
                    </div>

                    <div class="relative h-[320px]">
                        <div
                            class="absolute left-8 top-10 w-[300px] h-[300px] rounded-full bg-[radial-gradient(circle,#dfe8d8,#ccddc5_50%,transparent_70%)]">
                        </div>
                        <div
                            class="absolute right-8 bottom-2 h-[260px] w-[260px] rounded-full bg-[radial-gradient(circle,#dae6d1,#c8d6be_58%,transparent_75%)]">
                        </div>
                        <div class="absolute right-0 bottom-0 rotate-[10deg]">
                            <div class="bottle"
                                style="width:130px;height:180px;background:linear-gradient(180deg,#f2f0eb,#dce2d6);">
                                <div class="bottle-label"><span>PURELIS</span></div>
                            </div>
                        </div>
                        <div class="absolute left-20 bottom-10 rotate-[-18deg]">
                            <div class="bottle-small"
                                style="width:110px;height:160px;background:linear-gradient(180deg,#f3efe9,#d9d8cf);">
                                <div class="bottle-label" style="width:60%;height:22%;"><span>TONER</span></div>
                            </div>
                        </div>
                        <div
                            class="absolute right-20 top-6 h-36 w-36 rounded-full bg-[radial-gradient(circle,#f7f8f2,#e4ebdc_60%,transparent_75%)]">
                        </div>
                        <div
                            class="absolute left-0 bottom-0 w-40 h-24 rounded-[50%] bg-[radial-gradient(circle_at_center,#dfead8,#cfe0c4_58%,transparent_75%)]">
                        </div>
                    </div>
                </div>
            </section> -->
            <section class="mt-10 rounded-[30px] overflow-hidden border border-[#d2ded0]">

                <div class="relative min-h-[400px] bg-cover bg-center bg-no-repeat"
                    style="background-image: url('{{ asset('images/skincare-offer.png') }}');">

                    {{-- Optional light overlay --}}
                    <div class="absolute inset-0 bg-white/10"></div>

                    {{-- CONTENT --}}
                    <div class="relative z-10 p-8 lg:p-12">

                        <div class="max-w-[600px]">

                            {{-- Small heading --}}
                            <div class="text-[18px] font-semibold uppercase tracking-[0.12em] text-[#173d2d]">
                                Good for your skin.<br>
                                Good for the planet.
                            </div>

                            {{-- Main heading --}}
                            <div class="mt-3 text-[52px] md:text-[64px] leading-[0.92]
                           font-extrabold tracking-[-0.06em] text-[#1c3a2b]">
                                Up to 25% Off<br>
                                Sitewide
                            </div>

                            {{-- Button --}}
                            <button class="mt-8 inline-flex items-center justify-center
                           rounded-md bg-[#1c4d33] px-6 py-3
                           text-[11px] font-bold tracking-[0.2em]
                           uppercase text-white
                           hover:bg-[#153b27] transition">
                                Explore offers
                            </button>

                            {{-- Features --}}
                            <div class="mt-7 flex flex-wrap items-center gap-4 text-[13px] text-slate-700">

                                <div class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#1c4d33]"></span>
                                    Clean beauty
                                </div>

                                <div class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#1c4d33]"></span>
                                    Sustainable
                                </div>

                                <div class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#1c4d33]"></span>
                                    Eco-Friendly Packaging
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>
            <section class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-[28px] md:text-[32px] font-extrabold tracking-[-0.04em] text-[#1d2f24]">New arrivals
                    </h2>
                    <a href="{{ 'showallproduct' }}" class="text-[11px] font-bold tracking-[0.22em] uppercase text-[#1d3d2a]">View all</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    @foreach ($products as $product)
                        <a href="{{ route('product.detail', $product->id) }}" class="block">
                            <div class="rounded-[20px] border border-[#e5e5df] bg-[#f6f5f1] p-4 shadow-sm">
                                {{-- Product Image --}}
                                <div
                                    class="relative h-[210px] bg-[#f0eee8] rounded-[16px] overflow-hidden flex items-center justify-center">
                                    {{-- Background glow --}}
                                    <div
                                        class="absolute left-1/2 top-4 -translate-x-1/2 w-20 h-20 rounded-full bg-[#dce8d3]/70 blur-xl">
                                    </div>
                                    {{-- Image --}}
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover rounded-[16px]">
                                    {{-- Heart --}}
                                    <button
                                        class="absolute top-3 right-3 w-8 h-8 rounded-full border border-slate-300 bg-white/80 text-slate-500 flex items-center justify-center">
                                        <i data-lucide="heart" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                {{-- Product name --}}
                                <div class="mt-4 text-[16px] text-slate-700">
                                    {{ $product->name }}
                                </div>
                                {{-- Price --}}
                                <div class="mt-2 text-[28px] font-extrabold tracking-[-0.06em] text-[#1f2b24]">
                                    ₹{{ number_format($product->price, 0) }}
                                </div>
                                {{-- Add to cart --}}
                                <button
                                    class="mt-4 w-full rounded-md bg-[#1d3d2a] text-white text-[11px] font-bold tracking-[0.18em] uppercase py-3">
                                    Add to cart
                                </button>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="bg-[#1a3a2a] text-white mt-10">
            <div class="max-w-[1220px] mx-auto px-4 py-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full border border-white/60 flex items-center justify-center">
                                <i data-lucide="leaf" class="w-5 h-5 text-white"></i>
                            </div>
                            <div class="leading-none">
                                <div class="text-[24px] font-extrabold tracking-[-0.08em]">PURELIS</div>
                                <div class="text-[8px] tracking-[0.26em] text-white/70 mt-1">SKINCARE</div>
                            </div>
                        </div>
                        <div class="text-[12px] text-white/70 leading-6">At PURELIS, we believe in the power of nature
                            and science to help support your daily rituals. Our natural formulas and thoughtful
                            ingredients work in harmony to leave your skin feeling healthy and supported.</div>
                    </div>

                    <div>
                        <div class="text-[15px] font-bold mb-4">Free shipping</div>
                        <div class="space-y-3 text-[12px] text-white/70">
                            <div class="flex items-center gap-3"><i data-lucide="truck"
                                    class="w-4 h-4 text-white/80"></i> On orders over ₹499</div>
                            <div class="flex items-center gap-3"><i data-lucide="arrow-left-right"
                                    class="w-4 h-4 text-white/80"></i> Easy returns</div>
                            <div class="flex items-center gap-3"><i data-lucide="shield-check"
                                    class="w-4 h-4 text-white/80"></i> Secure payment</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-[15px] font-bold mb-4">Subscribe to our newsletter</div>
                        <div class="text-[12px] text-white/70 mb-3">Get exclusive offers, beauty tips &amp; new product
                            updates.</div>
                        <div class="flex">
                            <input type="email" placeholder="Enter your email address"
                                class="w-full rounded-l-md border border-white/25 bg-white/5 px-3 py-2 text-[12px] text-white placeholder:text-white/40 focus:outline-none">
                            <button
                                class="rounded-r-md bg-[#2a6a47] px-4 text-[11px] font-bold uppercase">Subscribe</button>
                        </div>
                    </div>

                    <div>
                        <div class="text-[15px] font-bold mb-4">About PURELIS</div>
                        <div class="text-[12px] text-white/70 leading-6">We focus on gentle, effective skincare for real
                            life. Learn more about our story, ingredients, and our commitment to conscious beauty.</div>
                        <div class="mt-4 flex items-center gap-3">
                            <span
                                class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center"><i
                                    data-lucide="facebook" class="w-4 h-4"></i></span>
                            <span
                                class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center"><i
                                    data-lucide="instagram" class="w-4 h-4"></i></span>
                            <span
                                class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center"><i
                                    data-lucide="youtube" class="w-4 h-4"></i></span>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-10 border-t border-white/15 pt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-[11px] text-white/65">
                    <div>© 2025 PURELIS Skincare. All Rights Reserved.</div>
                    <div class="flex flex-wrap items-center gap-5">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms &amp; Conditions</a>
                        <a href="#">Shipping Policy</a>
                        <a href="#">Contact Us</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>