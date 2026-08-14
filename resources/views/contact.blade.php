<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Furniture Hub to discuss furniture, interior design, renovation, and space planning projects.">
    <title>Contact Us | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    <section class="site-panel site-panel--section relative min-h-[560px] overflow-hidden bg-brand-dark lg:min-h-[650px]">
        <img src="{{ asset('images/services/hero.webp') }}" alt="Warm Furniture Hub interior" class="absolute inset-0 h-full w-full object-cover object-[center_48%]">
        <div class="absolute inset-0 bg-[linear-gradient(100deg,rgba(20,20,20,0.82)_0%,rgba(20,20,20,0.5)_52%,rgba(20,20,20,0.3)_100%)]"></div>

        @include('partials.site-header', ['activePage' => 'contact'])

        <div class="absolute inset-x-0 bottom-0 mx-auto grid w-full max-w-[1600px] gap-8 px-6 pb-14 text-white sm:px-10 sm:pb-20 lg:grid-cols-2 lg:px-14 lg:pb-24">
            <div>
                <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-white/80 before:block before:h-px before:w-10 before:bg-brand-orange">Contact Us</p>
                <h1 class="text-4xl font-medium leading-[1.1] tracking-[-0.04em] sm:text-5xl lg:text-[62px]">Let's create a space<br class="hidden sm:block"> that feels <span class="text-white/50">like you.</span></h1>
            </div>
            <p class="max-w-lg self-end text-sm leading-7 text-white/75 lg:justify-self-end">Whether you have a complete concept or just the beginning of an idea, our team is ready to listen, advise, and shape it with you.</p>
        </div>
    </section>

    <main class="bg-[#f1f3f2] py-20 sm:py-28 lg:py-36">
        <div class="mx-auto grid max-w-[1500px] gap-12 px-6 sm:px-10 lg:grid-cols-[0.78fr_1.22fr] lg:gap-16 lg:px-14 xl:gap-24">
            <section>
                <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-brand-orange">Reach Us</p>
                <h2 class="max-w-md text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl lg:text-[48px]">We'd love to hear<br>about <span class="text-gray-400">your vision.</span></h2>
                <p class="mt-7 max-w-md text-sm leading-7 text-gray-500">Share the details of your project and our team will get back to you as soon as possible.</p>

                <div class="mt-12 space-y-8 border-t border-gray-300 pt-9">
                    <article class="grid grid-cols-[32px_1fr] gap-4">
                        <span class="text-brand-orange" aria-hidden="true">01</span>
                        <div><h3 class="mb-2 text-sm font-semibold">Visit our store</h3><address class="text-xs not-italic leading-6 text-gray-500">No. 07, Sangabo Mawatha,<br>Borupana Road, Ratmalana, Sri Lanka.</address></div>
                    </article>
                    <article class="grid grid-cols-[32px_1fr] gap-4">
                        <span class="text-brand-orange" aria-hidden="true">02</span>
                        <div><h3 class="mb-2 text-sm font-semibold">Call or email</h3><p class="space-y-1 text-xs leading-6 text-gray-500"><a href="tel:0112632095" class="block hover:text-brand-orange">011 263 2095</a><a href="mailto:hello@furniturehub.com" class="block hover:text-brand-orange">hello@furniturehub.com</a></p></div>
                    </article>
                    <article class="grid grid-cols-[32px_1fr] gap-4">
                        <span class="text-brand-orange" aria-hidden="true">03</span>
                        <div><h3 class="mb-2 text-sm font-semibold">Opening hours</h3><p class="text-xs leading-6 text-gray-500">Monday - Saturday<br>9:00 AM - 6:00 PM</p></div>
                    </article>
                </div>
            </section>

            <section class="rounded bg-white p-6 shadow-sm sm:p-10 lg:p-12">
                <div class="mb-9 border-b border-gray-200 pb-7">
                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-orange">Start a conversation</p>
                    <h2 class="text-2xl font-medium tracking-[-0.03em] sm:text-3xl">Tell us about your project</h2>
                </div>

                @if (session('status'))
                    <div class="mb-7 border-l-2 border-emerald-500 bg-emerald-50 px-5 py-4 text-xs leading-5 text-emerald-700" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-7 border-l-2 border-red-500 bg-red-50 px-5 py-4 text-xs leading-5 text-red-700" role="alert">Please review the highlighted fields and try again.</div>
                @endif

                <form action="{{ route('contact.store') }}" method="post" class="grid gap-6 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="name" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Your name *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none transition focus:border-brand-orange" placeholder="Full name">
                        @error('name')<p class="mt-2 text-[10px] text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Email address *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none transition focus:border-brand-orange" placeholder="you@example.com">
                        @error('email')<p class="mt-2 text-[10px] text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Phone number</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none transition focus:border-brand-orange" placeholder="Optional">
                        @error('phone')<p class="mt-2 text-[10px] text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="subject" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Subject *</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none transition focus:border-brand-orange" placeholder="How can we help?">
                        @error('subject')<p class="mt-2 text-[10px] text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Project details *</label>
                        <textarea id="message" name="message" required minlength="10" maxlength="3000" rows="7" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none transition focus:border-brand-orange" placeholder="Tell us about your space, needs, timeline, or any ideas you already have...">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-2 text-[10px] text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2 flex flex-col gap-4 border-t border-gray-200 pt-7 sm:flex-row sm:items-center sm:justify-between">
                        <p class="max-w-sm text-[10px] leading-5 text-gray-400">By submitting this form, you agree that we may contact you regarding your enquiry.</p>
                        <button class="h-13 shrink-0 bg-brand-orange px-8 text-[10px] font-semibold uppercase tracking-[0.12em] text-white transition hover:bg-brand-orange-hover">Send message &rarr;</button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <section class="site-panel site-panel--section grid min-h-[470px] overflow-hidden bg-brand-dark text-white lg:grid-cols-[52%_48%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[470px]"><img src="{{ asset('images/home/contact.webp') }}" alt="Furniture Hub living space" class="absolute inset-0 h-full w-full object-cover"><div class="absolute inset-0 bg-gradient-to-r from-transparent to-brand-dark/60"></div></div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-16 xl:px-24"><div><p class="mb-5 text-[10px] uppercase tracking-[0.14em] text-gray-400">Furniture Hub</p><h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl">Thoughtful design.<br><span class="text-gray-500">Lasting comfort.</span></h2><a href="{{ route('services') }}" class="mt-8 inline-block border border-gray-600 px-7 py-4 text-[10px] font-semibold uppercase tracking-wide transition hover:border-brand-orange hover:bg-brand-orange">Explore our services</a></div></div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'contact-newsletter-email'])
</body>
</html>
