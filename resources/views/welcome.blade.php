<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Hub - Designer Furniture Modern Living</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800 antialiased">

    {{-- Hero Section with Floating Header --}}
    <section class="relative min-h-[720px] bg-gray-900 overflow-hidden flex flex-col justify-between">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=2000&auto=format&fit=crop" alt="Modern Living Patio" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/30 to-transparent"></div>

        {{-- Floating Header --}}
        <header class="relative z-50 mx-4 sm:mx-6 lg:mx-8 mt-4">
            <div class="bg-white rounded-lg flex items-center justify-between h-14 overflow-hidden shadow-lg">
                {{-- Logo with dark badge --}}
                <a href="/" class="flex items-center bg-brand-dark h-full px-5 rounded-l-lg">
                    <div class="flex flex-col leading-none">
                        <span class="font-bold text-sm tracking-widest text-white">FURNITURE</span>
                        <span class="text-[8px] tracking-[0.2em] uppercase text-gray-400">H U B .</span>
                    </div>
                </a>

                {{-- Main Nav --}}
                <nav class="hidden md:flex items-center space-x-7 px-6">
                    <a href="/" class="text-[11px] font-semibold text-brand-dark hover:text-brand-orange transition flex items-center tracking-wide uppercase">
                        HOME
                        <svg class="w-2.5 h-2.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <a href="/about-us" class="text-[11px] font-semibold text-gray-600 hover:text-brand-dark transition tracking-wide uppercase">ABOUT US</a>
                    <a href="#" class="text-[11px] font-semibold text-gray-600 hover:text-brand-dark transition tracking-wide uppercase">SHOP</a>
                    <a href="#" class="text-[11px] font-semibold text-gray-600 hover:text-brand-dark transition tracking-wide uppercase">SERVICES</a>
                    <a href="#" class="text-[11px] font-semibold text-gray-600 hover:text-brand-dark transition tracking-wide uppercase">PROJECTS</a>
                    <a href="#" class="text-[11px] font-semibold text-gray-600 hover:text-brand-dark transition tracking-wide uppercase">NEWS</a>
                </nav>

                {{-- Right Icons & Contact --}}
                <div class="flex items-center h-full">
                    <div class="flex items-center space-x-4 px-5 text-gray-600">
                        <button class="hover:text-brand-orange transition" title="Wishlist">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <button class="hover:text-brand-orange transition" title="Cart">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </button>
                        <button class="hover:text-brand-orange transition" title="Account">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </button>
                    </div>
                    <a href="#" class="bg-brand-orange text-white h-full px-6 flex items-center space-x-1.5 text-[11px] font-semibold tracking-wide hover:bg-brand-orange-hover transition uppercase rounded-r-lg">
                        <span>CONTACT</span>
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Hero Body --}}
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-16 w-full my-auto">
            <div class="max-w-2xl">
                <p class="text-xs font-bold tracking-[0.2em] text-white/90 mb-4 uppercase">BEST COLLECTIONS / UNIQUE RANGE</p>
                <h1 class="text-5xl sm:text-6xl md:text-7xl text-white font-bold tracking-tight leading-[1.1] mb-6">
                    <span class="font-medium text-4xl sm:text-5xl md:text-6xl">Designer</span> <span class="font-extrabold uppercase">FURNITURE</span><br>
                    <span class="font-extrabold uppercase">MODERN</span> <span class="font-medium text-4xl sm:text-5xl md:text-6xl italic">Living</span>
                </h1>
                <p class="text-gray-200 text-sm leading-relaxed max-w-md mb-8">
                    When a finished piece expresses our creativity, either through the natural beauty of the wood, the design or the marks of shaping.
                </p>
                <a href="#" class="inline-block bg-brand-orange text-white px-8 py-3.5 text-xs font-bold tracking-wider uppercase hover:bg-brand-orange-hover transition duration-300 shadow-md">
                    EXPLORE COLLECTION
                </a>
            </div>
        </div>

        {{-- Hero Bottom Tabs --}}
        <div class="relative w-full border-t border-white/20 bg-black/20 backdrop-blur-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12">
                    <a href="#" class="flex items-center justify-between group text-white">
                        <span class="text-xs sm:text-sm font-bold tracking-wider uppercase border-b-2 border-white pb-1">DESIGNER FURNITURE</span>
                        <svg class="w-4 h-4 text-white group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                    <a href="#" class="flex items-center justify-between group text-white/90 hover:text-white transition">
                        <span class="text-xs sm:text-sm font-bold tracking-wider uppercase pb-1">SPACE TRANSFORMATION</span>
                        <svg class="w-4 h-4 text-white group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                    <a href="#" class="flex items-center justify-between group text-white/90 hover:text-white transition">
                        <span class="text-xs sm:text-sm font-bold tracking-wider uppercase pb-1">CUSTOM DESIGN</span>
                        <svg class="w-4 h-4 text-white group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Products Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-2">OUR PRODUCTS</p>
                    <h2 class="font-serif text-3xl md:text-4xl text-brand-dark">
                        Discover <span class="font-semibold">more</span> for you
                    </h2>
                </div>
                <div class="flex items-center space-x-6 mt-4 md:mt-0 text-sm">
                    <button class="text-brand-orange font-medium border-b-2 border-brand-orange pb-1">NEW ARRIVAL</button>
                    <button class="text-gray-400 hover:text-brand-dark transition">BEST SELLING</button>
                    <button class="text-gray-400 hover:text-brand-dark transition">ALL</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                $products = [
                    ['img' => 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1519947486511-46149fa0a254?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                    ['img' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=500&fit=crop', 'colors' => ['#8B4513', '#D2691E', '#CD853F', '#DEB887']],
                ];
                @endphp

                @foreach($products as $product)
                <div class="group">
                    <div class="relative aspect-[4/5] overflow-hidden bg-gray-100 mb-4">
                        <img src="{{ $product['img'] }}" alt="Handicraft Wooden Chairs" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 left-3">
                            <div class="product-badge bg-white px-2 py-1.5 rounded-sm flex items-center space-x-1">
                                <svg class="w-3 h-3 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-[10px] font-medium text-gray-700">5 Stars, 16 Reviews</span>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-sm font-medium text-brand-dark mb-2">Handicraft Wooden Chairs</h3>
                    <div class="flex items-center space-x-1.5 mb-2">
                        @foreach($product['colors'] as $color)
                        <span class="w-3 h-3 rounded-full border border-gray-200" style="background-color: {{ $color }}"></span>
                        @endforeach
                        <span class="text-[10px] text-gray-400 ml-1">+ more</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-semibold text-brand-dark">LKR 9,000.00</span>
                        <span class="text-xs text-gray-400 line-through">LKR 12,000.00</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Video / Quality Section --}}
    <section class="relative bg-gray-50">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="relative h-[500px] lg:h-auto overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1611486212557-88be5ff6f941?q=80&w=1200&auto=format&fit=crop" alt="Craftsmanship Workshop" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="play-button w-16 h-16 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                        <svg class="w-6 h-6 text-brand-dark ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
            </div>
            <div class="flex items-center bg-white p-12 lg:p-20">
                <div class="max-w-md">
                    <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-3">QUALITY THAT ENDURES</p>
                    <h2 class="font-serif text-3xl md:text-4xl text-brand-dark mb-6 leading-tight">
                        We know how to<br>deliver your vision
                    </h2>
                    <p class="text-gray-500 text-sm leading-relaxed mb-8">
                        Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                    </p>
                    <a href="#" class="inline-block bg-brand-orange text-white px-8 py-3 text-sm font-medium tracking-wide hover:bg-brand-orange-hover transition duration-300">
                        EXPLORE MORE
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories / Features --}}
    <section class="grid grid-cols-1 md:grid-cols-3">
        <div class="relative h-80 overflow-hidden group cursor-pointer">
            <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=600&h=400&fit=crop" alt="Trends" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-8">
                <p class="text-xs text-gray-300 mb-1">Inspired by Today.</p>
                <div class="flex items-center justify-between w-64">
                    <h3 class="text-xl font-serif text-white italic">Trends/Style</h3>
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </div>
        <div class="relative h-80 overflow-hidden group cursor-pointer">
            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&h=400&fit=crop" alt="Craftsmanship" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-8">
                <p class="text-xs text-gray-300 mb-1">In-Depth Details.</p>
                <div class="flex items-center justify-between w-64">
                    <h3 class="text-xl font-serif text-white italic">Craftsmanship</h3>
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </div>
        <div class="relative h-80 overflow-hidden group cursor-pointer">
            <img src="https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=600&h=400&fit=crop" alt="Materials" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-8">
                <p class="text-xs text-gray-300 mb-1">Materials That Matter.</p>
                <div class="flex items-center justify-between w-64">
                    <h3 class="text-xl font-serif text-white italic">Materials & Care</h3>
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Services / Expertise --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-2">OUR EXPERTISE</p>
                <h2 class="font-serif text-3xl md:text-4xl text-brand-dark max-w-xl mx-auto leading-tight">
                    Curating the perfect pieces to complete your space
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                $services = [
                    ['icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4', 'title' => 'Renovating and remodeling', 'desc' => 'From simple repairs to complete makeovers, we give your furniture a second life.'],
                    ['icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'title' => 'Custom design consultation', 'desc' => 'Tailored ideas, crafted to fit your home. Let\'s turn your vision into furniture.'],
                    ['icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z', 'title' => 'Space planning and layout', 'desc' => 'Smart layouts that maximize comfort and flow, making every room work beautifully.'],
                    ['icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'title' => '3D design visualization', 'desc' => 'Preview your space in lifelike 3D before making decisions. Explore layouts, colors, and styles.'],
                ];
                @endphp

                @foreach($services as $service)
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto mb-6 flex items-center justify-center border border-gray-200 rounded-sm group-hover:border-brand-orange transition">
                        <svg class="w-8 h-8 text-gray-400 group-hover:text-brand-orange transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $service['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-sm font-semibold text-brand-dark mb-3">{{ $service['title'] }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">{{ $service['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Projects --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-2">FEATURED PROJECTS</p>
                    <h2 class="font-serif text-3xl md:text-4xl text-brand-dark leading-tight">
                        Experience the art of<br>interior design
                    </h2>
                </div>
                <a href="#" class="mt-4 md:mt-0 inline-block bg-brand-orange text-white px-6 py-2.5 text-sm font-medium hover:bg-brand-orange-hover transition">ALL PROJECTS</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                $projects = [
                    ['img' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=500&h=600&fit=crop', 'cat' => 'FURNITURE & DECOR', 'title' => 'Transforming spaces, elevating lifestyles'],
                    ['img' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=500&h=600&fit=crop', 'cat' => 'CUSTOM DESIGN', 'title' => 'Where elegance meets functionality'],
                    ['img' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500&h=600&fit=crop', 'cat' => 'FURNITURE & DECOR', 'title' => 'Bringing beauty and balance to every room'],
                ];
                @endphp

                @foreach($projects as $project)
                <div class="group cursor-pointer">
                    <div class="relative aspect-[4/5] overflow-hidden mb-5">
                        <img src="{{ $project['img'] }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <p class="text-[10px] tracking-wider text-gray-400 mb-2">{{ $project['cat'] }}</p>
                    <div class="flex items-center justify-between border-b border-gray-200 pb-4">
                        <h3 class="text-sm font-medium text-brand-dark group-hover:text-brand-orange transition">{{ $project['title'] }}</h3>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-brand-orange transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="relative bg-brand-dark overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="relative h-[500px] lg:h-auto">
                <img src="https://images.unsplash.com/photo-1592078615290-033ee584e267?q=80&w=1000&auto=format&fit=crop" alt="Testimonial" class="w-full h-full object-cover">
            </div>
            <div class="relative flex items-center">
                <div class="absolute inset-0 testimonial-gradient"></div>
                <div class="relative p-12 lg:p-20 max-w-xl">
                    <p class="text-xs tracking-[0.2em] text-gray-400 uppercase mb-3">TESTIMONIALS</p>
                    <h2 class="font-serif text-3xl md:text-4xl text-white mb-8">What our clients say</h2>
                    <p class="text-gray-400 text-sm leading-relaxed mb-8 italic">
                        "Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis."
                    </p>
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-full bg-gray-600 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Kumara Perera" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Kumara Perera</p>
                            <p class="text-gray-500 text-xs">Colombo, Sri Lanka</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-8">
                        <span class="w-2 h-2 rounded-full bg-brand-orange"></span>
                        <span class="w-2 h-2 rounded-full bg-gray-600"></span>
                        <span class="w-2 h-2 rounded-full bg-gray-600"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- News Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-2">NEWS</p>
                <h2 class="font-serif text-3xl md:text-4xl text-brand-dark max-w-xl leading-tight">
                    Latest news, and inspirations from our design team
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @for($i = 0; $i < 3; $i++)
                <div class="group cursor-pointer">
                    <div class="mb-4">
                        <p class="text-[10px] text-gray-400 mb-2 uppercase tracking-wider">August 15, 2025</p>
                        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-brand-dark group-hover:text-brand-orange transition leading-snug">
                                Furniture: How we make each<br>piece unique
                            </h3>
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                    </p>
                </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="relative h-[400px] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=2000&auto=format&fit=crop" alt="Dream Space" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative h-full flex items-center justify-end max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-md text-right">
                <p class="text-xs tracking-[0.2em] text-gray-300 uppercase mb-3">CONTACT US</p>
                <h2 class="font-serif text-3xl md:text-4xl text-white mb-6 leading-tight">
                    Your dream space<br>starts here...!
                </h2>
                <a href="#" class="inline-block bg-brand-orange text-white px-8 py-3 text-sm font-medium tracking-wide hover:bg-brand-orange-hover transition duration-300">
                    CONTACT US NOW
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-brand-dark text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 mb-12">
                {{-- Brand & Newsletter --}}
                <div class="lg:col-span-4">
                    <a href="#" class="flex flex-col leading-none mb-6">
                        <span class="font-bold text-2xl tracking-widest font-sans">FURNITURE</span>
                        <span class="text-xs tracking-[0.3em] font-sans uppercase">H U B .</span>
                    </a>
                    <div class="flex space-x-4 mb-8">
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange hover:text-brand-orange transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange hover:text-brand-orange transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange hover:text-brand-orange transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange hover:text-brand-orange transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01M7.5 3h9a4.5 4.5 0 014.5 4.5v9a4.5 4.5 0 01-4.5 4.5h-9A4.5 4.5 0 013 16.5v-9A4.5 4.5 0 017.5 3z"/></svg>
                        </a>
                    </div>
                    <p class="text-xs text-gray-400 mb-4">Sign up for Exclusive News</p>
                    <p class="text-xs text-gray-500 mb-4">Stay connected with us and never miss a beat.</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email address" class="bg-transparent border border-gray-700 text-white text-xs px-4 py-2.5 w-full focus:outline-none focus:border-brand-orange transition">
                        <button class="bg-brand-orange text-white px-4 py-2.5 text-xs font-medium hover:bg-brand-orange-hover transition">Subscribe</button>
                    </div>
                    <p class="text-[10px] text-gray-600 mt-2">By Submitting this form you agree with our Terms & Conditions</p>
                </div>

                {{-- Links --}}
                <div class="lg:col-span-2 lg:col-start-6">
                    <h4 class="text-xs font-semibold tracking-wider uppercase mb-6">Store</h4>
                    <ul class="space-y-3 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-white transition">0112823205</a></li>
                        <li><a href="#" class="hover:text-white transition">hello@furniturehub.com</a></li>
                        <li class="leading-relaxed">No. 07, Sangabo Mawatha,<br>Borupana Road, Ratmalana,<br>Sri Lanka.</li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h4 class="text-xs font-semibold tracking-wider uppercase mb-6">Company</h4>
                    <ul class="space-y-3 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-white transition">About</a></li>
                        <li><a href="#" class="hover:text-white transition">Our Shop</a></li>
                        <li><a href="#" class="hover:text-white transition">Projects</a></li>
                        <li><a href="#" class="hover:text-white transition">News</a></li>
                        <li><a href="#" class="hover:text-white transition">Testimonials</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h4 class="text-xs font-semibold tracking-wider uppercase mb-6">Store</h4>
                    <ul class="space-y-3 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Help & Faqs</a></li>
                        <li><a href="#" class="hover:text-white transition">Return Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Coming Soon</a></li>
                    </ul>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row items-center justify-between">
                <p class="text-[10px] text-gray-500 mb-4 md:mb-0">© Furniture Hub 2025. All rights reserved.</p>
                <div class="flex items-center space-x-6 text-[10px] text-gray-500">
                    <span>Developed by <span class="text-brand-orange">7Needle Pvt Ltd</span></span>
                    <a href="#" class="hover:text-white transition">Terms & Conditions</a>
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Cookies</a>
                </div>
                <div class="flex items-center space-x-2 mt-4 md:mt-0">
                    <div class="w-8 h-5 bg-gray-700 rounded flex items-center justify-center text-[8px] text-white font-bold">VISA</div>
                    <div class="w-8 h-5 bg-gray-700 rounded flex items-center justify-center text-[8px] text-white font-bold">MC</div>
                    <div class="w-8 h-5 bg-gray-700 rounded flex items-center justify-center text-[8px] text-white font-bold">AMEX</div>
                    <div class="w-8 h-5 bg-gray-700 rounded flex items-center justify-center text-[8px] text-white font-bold">PP</div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
