<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>PURELIS - All Products</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="https://unpkg.com/lucide@latest"></script>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');

		body {
			font-family: 'Manrope', sans-serif;
			background: #f4f5f0;
		}

		.brand-shadow {
			box-shadow: 0 1px 0 rgba(10, 20, 12, 0.06);
		}

		.hero-bg {
			background: linear-gradient(180deg, #dfe8d8 0%, #dfe7d7 100%);
		}

		.filter-pill {
			border: 1px solid rgba(31, 45, 35, 0.15);
			background: rgba(255, 255, 255, 0.08);
			color: #2f3a32;
		}

		.filter-pill.active {
			background: #1e4d39;
			color: white;
			border-color: #1e4d39;
		}

		.product-card {
			background: linear-gradient(180deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.02));
			border: 1px solid #d9dbd1;
			border-radius: 16px;
		}

		.card-art {
			background: #f3f4f0;
			border-radius: 14px 14px 0 0;
		}

		.leaf-blob {
			position: absolute;
			width: 74px;
			height: 86px;
			background: linear-gradient(135deg, rgba(89, 128, 75, 0.88), rgba(54, 106, 65, 0.72));
			border-radius: 100% 0 100% 0;
			transform: rotate(-18deg);
			opacity: 0.92;
			box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.13);
		}

		.leaf-blob::before {
			content: "";
			position: absolute;
			inset: 12px 32px 12px 12px;
			border-left: 2px solid rgba(255, 255, 255, 0.36);
			border-radius: 999px;
			transform: rotate(12deg);
		}

		.bottle {
			position: absolute;
			left: 50%;
			bottom: 18px;
			transform: translateX(-50%);
			width: 84px;
			height: 120px;
			border-radius: 18px 18px 16px 16px;
			background: linear-gradient(180deg, #f6f4ef 0%, #dfe7d4 100%);
			border: 1px solid rgba(50, 60, 48, 0.12);
			box-shadow: 0 16px 18px rgba(40, 52, 38, 0.14);
		}

		.bottle::before {
			content: "";
			position: absolute;
			left: 50%;
			top: -28px;
			transform: translateX(-50%);
			width: 42px;
			height: 30px;
			border-radius: 12px 12px 8px 8px;
			background: linear-gradient(180deg, #efefe9 0%, #c5c9b9 100%);
			border: 1px solid rgba(50, 60, 48, 0.12);
		}

		.bottle::after {
			content: "";
			position: absolute;
			left: 50%;
			top: 10px;
			transform: translateX(-50%);
			width: 26px;
			height: 4px;
			border-radius: 999px;
			background: rgba(61, 71, 58, 0.38);
		}

		.bottle.green {
			background: linear-gradient(180deg, #edf6ef 0%, #dce8d9 100%);
		}

		.bottle.dark {
			background: linear-gradient(180deg, #3d3631 0%, #513c2e 100%);
		}

		.bottle.cream {
			background: linear-gradient(180deg, #f8f5ef 0%, #e6e9e1 100%);
		}

		.bottle.white {
			background: linear-gradient(180deg, #fbfaf8 0%, #edf0e9 100%);
		}

		.bottle.small {
			width: 78px;
			height: 110px;
		}

		.bottle-label {
			position: absolute;
			left: 50%;
			top: 52%;
			transform: translate(-50%, -50%);
			width: 62%;
			height: 22%;
			border-radius: 6px;
			background: rgba(255, 255, 255, 0.18);
			border: 1px solid rgba(255, 255, 255, 0.4);
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 7px;
			letter-spacing: 0.14em;
			font-weight: 700;
			color: rgba(30, 40, 32, 0.76);
		}

		.bottle.dark .bottle-label {
			color: rgba(255, 255, 255, 0.8);
			border-color: rgba(255, 255, 255, 0.22);
		}

		.hero-bottle {
			position: absolute;
			bottom: 0;
			width: 104px;
			height: 142px;
			border-radius: 18px 18px 16px 16px;
			background: linear-gradient(180deg, #f0f2eb 0%, #dfe5d6 100%);
			border: 1px solid rgba(40, 50, 39, 0.12);
			box-shadow: 0 20px 24px rgba(41, 52, 38, 0.12);
		}

		.hero-bottle::before {
			content: "";
			position: absolute;
			left: 50%;
			top: -34px;
			transform: translateX(-50%);
			width: 54px;
			height: 40px;
			border-radius: 12px 12px 8px 8px;
			background: linear-gradient(180deg, #efeee9 0%, #c5c8be 100%);
			border: 1px solid rgba(40, 50, 39, 0.12);
		}

		.hero-bottle::after {
			content: "";
			position: absolute;
			left: 50%;
			top: 12px;
			transform: translateX(-50%);
			width: 38px;
			height: 5px;
			border-radius: 999px;
			background: rgba(61, 71, 58, 0.42);
		}

		.hero-bottle .hero-label {
			position: absolute;
			left: 50%;
			top: 52%;
			transform: translate(-50%, -50%);
			width: 64%;
			height: 24%;
			border-radius: 8px;
			background: rgba(255, 255, 255, 0.14);
			border: 1px solid rgba(255, 255, 255, 0.4);
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 8px;
			letter-spacing: 0.15em;
			font-weight: 800;
			color: rgba(24, 34, 28, 0.72);
		}

		.hero-green {
			background: linear-gradient(180deg, #f1f7ef 0%, #dce8d8 100%);
		}

		.hero-cream {
			background: linear-gradient(180deg, #f9f5f0 0%, #e7ece1 100%);
		}

		.hero-dark {
			background: linear-gradient(180deg, #201f1b 0%, #4e4a45 100%);
		}

		.hero-dark .hero-label {
			color: rgba(255, 255, 255, 0.84);
			border-color: rgba(255, 255, 255, 0.2);
		}

		.stone {
			position: absolute;
			bottom: 0;
			width: 130px;
			height: 46px;
			border-radius: 50%;
			background: rgba(200, 204, 187, 0.9);
			box-shadow: inset 0 0 0 1px rgba(88, 96, 83, 0.07);
		}
	</style>
</head>

<body class="text-[#1e2a24]">
	<div class="w-full bg-[#1f4c36] text-white text-center text-[11px] font-semibold tracking-wide py-2 relative">
		Free shipping on orders over ₹499 | Use code: PURE20 for 20% OFF
		<div class="absolute right-6 top-1/2 -translate-y-1/2 hidden md:flex items-center gap-2">
			<span class="w-4 h-4 rounded-full border border-white/40 flex items-center justify-center"><i
					data-lucide="facebook" class="w-2.5 h-2.5"></i></span>
			<span class="w-4 h-4 rounded-full border border-white/40 flex items-center justify-center"><i
					data-lucide="instagram" class="w-2.5 h-2.5"></i></span>
			<span class="w-4 h-4 rounded-full border border-white/40 flex items-center justify-center"><i
					data-lucide="shopping-bag" class="w-2.5 h-2.5"></i></span>
		</div>
	</div>

	<header class="brand-shadow bg-[#fafaf7]">
		<div class="max-w-[1260px] mx-auto px-5 py-4 flex items-center justify-between">
			<div class="flex items-center gap-3">
				<div
					class="w-10 h-10 rounded-full border border-[#2e3d37] flex items-center justify-center text-[#1d3d2a]">
					<i data-lucide="leaf" class="w-5 h-5"></i>
				</div>
				<div class="leading-none">
					<div class="text-[30px] font-extrabold tracking-[-0.08em] text-[#1e2d29]">PURELIS</div>
					<div class="mt-1 text-[9px] tracking-[0.34em] text-[#7b847c] font-bold">SKINCARE</div>
				</div>
			</div>

			<nav
				class="hidden lg:flex items-center gap-8 text-[11px] font-bold uppercase tracking-[0.15em] text-[#253530]">
				<a href="{{ '/' }}" class="hover:text-[#1d4e38]">Home</a>
				<a href="#" class="hover:text-[#1d4e38]">Shop <span class="ml-1 text-[10px]">▼</span></a>
				<a href="#" class="hover:text-[#1d4e38]">Collections <span class="ml-1 text-[10px]">▼</span></a>
				<a href="#" class="hover:text-[#1d4e38]">About us</a>
				<a href="#" class="hover:text-[#1d4e38]">Blog</a>
				<a href="#" class="hover:text-[#1d4e38]">Contact</a>
			</nav>

			<div class="flex items-center gap-2 md:gap-3 text-[#24352f]">
				<button
					class="w-9 h-9 rounded-full border border-[#dfe0d4] bg-white/20 flex items-center justify-center"><i
						data-lucide="search" class="w-4 h-4"></i></button>
				<button
					class="w-9 h-9 rounded-full border border-[#dfe0d4] bg-white/20 flex items-center justify-center"><i
						data-lucide="shopping-bag" class="w-4 h-4"></i></button>
				<button
					class="w-9 h-9 rounded-full border border-[#dfe0d4] bg-white/20 flex items-center justify-center"><i
						data-lucide="user" class="w-4 h-4"></i></button>
			</div>
		</div>
	</header>

	<section class="hero-bg relative overflow-hidden">
		<div class="max-w-[1260px] mx-auto px-5 pb-0 pt-8 relative min-h-[220px] md:min-h-[250px]">
			<div class="relative z-10 pl-2 md:pl-5 pt-3">
				<h1
					class="text-[2.6rem] md:text-[4.2rem] font-extrabold tracking-[-0.08em] leading-none text-[#1a2d29]">
					All Products</h1>
				<p class="mt-3 text-[1.1rem] md:text-[1.5rem] text-[#3c4d45] font-medium">Pure care for healthier,
					brighter skin.</p>
			</div>

			<div class="absolute right-0 bottom-0 w-[58%] h-[210px] hidden md:block">
				<div class="absolute left-10 top-10 leaf-blob"></div>
				<div class="absolute right-32 top-14 leaf-blob" style="transform: rotate(25deg) scale(1.1);"></div>
				<div class="absolute right-4 top-20 leaf-blob" style="transform: rotate(-25deg) scale(1.3);"></div>
				<div class="absolute left-28 top-16 leaf-blob" style="transform: rotate(18deg) scale(1.15);"></div>
				<div class="absolute left-56 bottom-8 leaf-blob" style="transform: rotate(-6deg) scale(1.05);"></div>

				<div class="stone left-12"></div>
				<div class="stone right-28"></div>
				<div class="stone right-2"></div>

				<div class="absolute bottom-6 left-24 w-[104px] h-[142px] hero-bottle hero-green">
					<div class="hero-label">INNISFREE</div>
				</div>
				<div class="absolute bottom-3 left-44 w-[104px] h-[142px] hero-bottle hero-dark" style="left: 38%;">
					<div class="hero-label">INNISFREE</div>
				</div>
				<div class="absolute bottom-1 left-64 w-[130px] h-[140px] hero-bottle hero-cream"
					style="left: 58%; width: 120px; height: 142px;">
					<div class="hero-label">Cue</div>
				</div>
				<div class="absolute bottom-2 left-80 w-[90px] h-[130px] hero-bottle hero-cream"
					style="left: 76%; width: 90px; height: 128px;">
					<div class="hero-label">SPF 50+</div>
				</div>
			</div>
		</div>
	</section>

	<main class="max-w-[1260px] mx-auto px-5 pt-6 pb-6">
		<div class="flex items-center gap-2 text-[13px] text-[#69726d] mb-4">
			<span>Home</span>
			<span>›</span>
			<span>Shop</span>
			<span>›</span>
			<span class="font-bold text-[#2b3f35]">All Products</span>
		</div>

		<div
			class="rounded-[14px] border border-[#d7d9d1] bg-[#f7f7f3] px-3 py-3 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
			<div class="flex flex-wrap items-center gap-2">

				{{-- All Products --}}
				<a href="{{ route('products.all') }}" class="rounded-full px-4 py-2 text-sm font-semibold min-w-[122px] text-center
        			border border-gray-300 hover:bg-[#1c4d33] hover:text-white transition">
					All Products
				</a>

				{{-- Categories --}}
				@foreach($categories as $category)

					<a href="{{ route('products.category', $category->name) }}" class="rounded-full px-4 py-2 text-sm font-semibold text-center
									border border-gray-300 hover:bg-[#1c4d33] hover:text-white transition">
						{{ $category->name }}
					</a>

				@endforeach

			</div>

			<div class="flex items-center gap-3 ml-auto">
				<form action="{{ route('products.all') }}" method="GET">
					<div class="relative min-w-[230px]">

						<span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#58665d]">
							<i data-lucide="search" class="w-4 h-4"></i>
						</span>

						<input type="text" name="search" value="{{ request('search') }}"
							placeholder="Search products..."
							class="w-full h-10 rounded-full border border-[#d4d7cf] bg-white/20 pl-9 pr-3 text-sm text-[#2a352f] placeholder:text-[#62706b] outline-none">

					</div>
				</form>
				<div class="relative min-w-[146px]">
					<select
						class="w-full h-10 rounded-full border border-[#d4d7cf] bg-white/20 px-3 pr-8 text-sm text-[#2b332e] appearance-none outline-none">
						<option>Sort by: Featured</option>
					</select>
					<span class="absolute right-3 top-1/2 -translate-y-1/2 text-[#2a352f]">▾</span>
				</div>
			</div>
		</div>

		<div class="mt-5 mb-4 text-[14px] text-[#4b544f]">Showing 1-12 of 48 products</div>
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
			@if($products->count() > 0)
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
			@else
				<div class="col-span-full text-center py-16">
					<div class="text-gray-400 mb-3">
						<i data-lucide="search-x" class="w-10 h-10 mx-auto"></i>
					</div>
					<h3 class="text-lg font-semibold text-gray-700">
						No products found
					</h3>
					<p class="text-sm text-gray-500 mt-1">
						We couldn't find any product matching
						"{{ request('search') }}"
					</p>
				</div>
			@endif
		</div>
	</main>
	<script>
		lucide.createIcons();
	</script>
</body>

</html>