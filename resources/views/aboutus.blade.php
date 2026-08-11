<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Furniture Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800 antialiased">

    {{-- Navigation --}}
    <nav class="bg-white text-brand-dark relative z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo --}}
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex flex-col leading-none">
                        <span class="font-bold text-xl tracking-widest font-sans text-brand-dark">FURNITURE</span>
                        <span class="text-[10px] tracking-[0.3em] font-sans uppercase text-brand-dark">H U B .</span>
                    </a>
                </div>

                {{-- Main Nav --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-sm font-medium text-gray-500 hover:text-brand-dark transition">HOME</a>
                    <a href="/about-us" class="text-sm font-medium text-brand-dark font-semibold">ABOUT US</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-brand-dark transition">SHOP</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-brand-dark transition">SERVICES</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-brand-dark transition">PROJECTS</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-brand-dark transition">NEWS</a>
                </div>

                {{-- Right Icons --}}
                <div class="flex items-center space-x-5">
                    <button class="hover:text-brand-orange transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <button class="hover:text-brand-orange transition relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-brand-orange text-[10px] flex items-center justify-center rounded-full text-white">2</span>
                    </button>
                    <button class="hover:text-brand-orange transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <button class="hover:text-brand-orange transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </button>
                    <a href="#" class="bg-brand-orange text-white px-5 py-2 text-xs font-medium tracking-wide hover:bg-brand-orange-hover transition">CONTACT</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative h-[500px] bg-gray-900 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=2000&auto=format&fit=crop" alt="About Furniture Hub" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 hero-gradient-about"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-end pb-16">
            <div class="max-w-2xl">
                <p class="text-xs tracking-[0.2em] text-gray-300 mb-4 uppercase font-medium">ABOUT</p>
                <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white font-medium leading-tight">
                    We create things that<br>matter
                </h1>
            </div>
        </div>
    </section>

    {{-- Vision / Mission / Core Value --}}
    <section class="bg-brand-dark py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <h3 class="text-white font-medium text-lg mb-4">Our Vision</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        To redefine modern architecture by creating inspiring, sustainable, and functional spaces that shape the future.
                    </p>
                </div>
                <div>
                    <h3 class="text-white font-medium text-lg mb-4">Our Mission</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        To deliver innovative, client-focused architectural solutions that blend aesthetics, efficiency, and environmental responsibility.
                    </p>
                </div>
                <div>
                    <h3 class="text-white font-medium text-lg mb-4">Core Value</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        To uphold innovation, sustainability, excellence, and collaboration in every project, ensuring timeless design and meaningful impact.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Culture Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-4">OUR CULTURE</p>
            <h2 class="font-serif text-3xl md:text-4xl text-brand-dark mb-8 leading-tight">
                Our purpose is to improve lives<br>through what we do.
            </h2>
            
            <div class="space-y-6 text-sm text-gray-500 leading-relaxed">
                <p>
                    Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                </p>
                
                <div class="quote-border pl-6 py-2 my-8">
                    <p class="text-gray-600 italic font-serif text-base leading-relaxed">
                        "Tristique quam velit sit luctus. Pretium nec amet, amet habitasse diam. Nulla faucibus ac magna vestibulum. Tincidunt placerat."
                    </p>
                </div>
                
                <p>
                    Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                </p>
            </div>
        </div>
    </section>

    {{-- Gallery Grid --}}
    <section class="bg-white pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Left large image --}}
                <div class="md:col-span-1 relative h-[500px] overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=600&h=800&fit=crop" alt="Gallery 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                </div>
                
                {{-- Middle column --}}
                <div class="md:col-span-1 flex flex-col gap-4">
                    <div class="relative h-[240px] overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=600&h=400&fit=crop" alt="Gallery 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="relative h-[240px] overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1592078615290-033ee584e267?w=600&h=400&fit=crop" alt="Gallery 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                </div>
                
                {{-- Right column --}}
                <div class="md:col-span-1 flex flex-col gap-4">
                    <div class="relative h-[240px] overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600&h=400&fit=crop" alt="Gallery 4" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="relative h-[240px] overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&h=400&fit=crop" alt="Gallery 5" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute bottom-4 right-4">
                            <a href="#" class="inline-flex items-center bg-white/90 backdrop-blur-sm text-brand-dark px-4 py-2 text-xs font-medium hover:bg-white transition">
                                View All
                                <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Us Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.2em] text-gray-500 uppercase mb-4">WHY US?</p>
            <h2 class="font-serif text-3xl md:text-4xl text-brand-dark mb-8 leading-tight">
                We conduct all business with the<br>highest standards
            </h2>
            
            <div class="space-y-6 text-sm text-gray-500 leading-relaxed">
                <p>
                    Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                </p>
                <p>
                    Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.
                </p>
            </div>
        </div>
    </section>

    {{-- Features / Expertise Section --}}
    <section class="relative bg-gray-900 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Left Image with Dashed Circle --}}
            <div class="lg:col-span-5 relative h-[500px] lg:h-auto">
                <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&h=600&fit=crop" alt="Tailored Design" class="w-full h-full object-cover">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="dashed-circle w-64 h-64 flex items-center justify-center">
                        <div class="text-center text-white">
                            <h4 class="font-medium text-sm mb-2">Tailored Design Solutions</h4>
                            <p class="text-xs text-gray-300 leading-relaxed max-w-[180px] mx-auto">Every project is customized to reflect your unique lifestyle and vision.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Middle Content --}}
            <div class="lg:col-span-4 bg-brand-dark p-12 lg:p-16 flex flex-col justify-center">
                <div class="mb-8">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 text-brand-orange mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-white font-medium text-sm">Proven Expertise</span>
                    </div>
                    <p class="text-gray-400 text-xs leading-relaxed">A portfolio of diverse projects</p>
                </div>
                
                <div class="flex space-x-1 mb-8">
                    <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-gray-600 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                
                <div>
                    <h4 class="text-white font-medium text-sm mb-2">Client-Centered Approach</h4>
                    <p class="text-gray-400 text-xs leading-relaxed">Your ideas and feedback guide us at every stage of the process.</p>
                </div>
            </div>
            
            {{-- Right Image with Quote --}}
            <div class="lg:col-span-3 relative h-[400px] lg:h-auto">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500&h=600&fit=crop&crop=face" alt="CEO" class="w-full h-full object-cover">
                <div class="absolute top-6 left-6 right-6">
                    <p class="text-white text-sm font-medium italic leading-relaxed">"We incorporate eco-conscious methods without compromising luxury"</p>
                </div>
                <div class="absolute bottom-6 left-6">
                    <h4 class="text-white font-medium text-sm">Client-Centered Approach</h4>
                    <p class="text-gray-300 text-xs mt-1">CEO of Furniture Hub</p>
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
                    <span>Designed by <span class="text-brand-orange">WebLanka</span></span>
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
