<footer class="site-panel site-panel--footer bg-brand-dark px-5 pb-8 pt-16 text-white sm:px-8 lg:px-12 lg:pt-24">
    <div class="mx-auto max-w-[1600px]">
        <div class="mb-16 flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between lg:mb-20">
            <a href="{{ route('home') }}" class="flex flex-col leading-none" aria-label="Furniture Hub home">
                <span class="text-3xl font-bold tracking-[0.15em]">FURNITURE</span>
                <span class="mt-1 text-base font-semibold tracking-[0.34em]">HUB.</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="#" aria-label="Twitter" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark transition hover:bg-brand-orange hover:text-white"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg></a>
                <a href="#" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark transition hover:bg-brand-orange hover:text-white"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg></a>
                <a href="#" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark transition hover:bg-brand-orange hover:text-white"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33zM9.75 15.02V8.48l5.75 3.27-5.75 3.27z"/></svg></a>
                <a href="#" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark transition hover:bg-brand-orange hover:text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg></a>
            </div>
        </div>

        <div class="grid gap-12 pb-16 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-5">
                <h3 class="mb-5 text-sm font-medium">Sign up for Exclusive News</h3>
                <p class="mb-10 text-xs text-gray-400">Stay connected with us and never miss a beat.</p>
                @if (session('newsletter_status'))
                    <p class="mb-4 border-l-2 border-emerald-500 bg-white/5 px-4 py-3 text-xs text-emerald-300" role="status">{{ session('newsletter_status') }}</p>
                @endif
                @error('newsletter_email')
                    <p class="mb-4 border-l-2 border-red-500 bg-white/5 px-4 py-3 text-xs text-red-300" role="alert">{{ $message }}</p>
                @enderror
                <form class="max-w-[510px]" action="{{ route('newsletter.store') }}" method="post">
                    @csrf
                    <label for="{{ $newsletterId ?? 'newsletter-email' }}" class="sr-only">Your email address</label>
                    <div class="flex border-b border-gray-500">
                        <input id="{{ $newsletterId ?? 'newsletter-email' }}" name="newsletter_email" type="email" value="{{ old('newsletter_email') }}" required maxlength="150" autocomplete="email" placeholder="Your email address" class="min-w-0 flex-1 bg-transparent py-3 text-xs text-white outline-none placeholder:text-gray-400">
                        <button type="submit" class="flex items-center gap-2 py-3 text-xs text-white transition hover:text-brand-orange">Subscribe <span aria-hidden="true">↗</span></button>
                    </div>
                </form>
                <p class="mt-4 text-[10px] text-gray-500">By Submitting the form you agree with our <a href="#" class="underline hover:text-white">Terms &amp; Conditions</a></p>
            </div>

            <div class="lg:col-span-3">
                <h3 class="mb-6 text-sm font-medium">Store</h3>
                <address class="space-y-4 text-xs not-italic leading-6 text-gray-400">
                    <a href="tel:0112632095" class="block hover:text-white">0112632095</a>
                    <a href="mailto:hello@furniturehub.com" class="block hover:text-white">hello@furniturehub.com</a>
                    <p>No. 07, Sangabo Mawatha,<br>Borupana Road, Ratmalana,<br>Sri Lanka.</p>
                </address>
            </div>

            <div class="lg:col-span-2">
                <h3 class="mb-6 text-sm font-medium">Company</h3>
                <ul class="space-y-4 text-xs text-gray-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-white">Our Shop</a></li>
                    <li><a href="{{ route('projects') }}" class="hover:text-white">Projects</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white">News</a></li>
                    <li><a href="#" class="hover:text-white">Testimonials</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="mb-6 text-sm font-medium">Store</h3>
                <ul class="space-y-4 text-xs text-gray-400">
                    <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white">Help &amp; Faqs</a></li>
                    <li><a href="#" class="hover:text-white">Return Policy</a></li>
                    <li><a href="#" class="hover:text-white">Coming Soon</a></li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col gap-6 border-t border-gray-600 py-7 text-[10px] text-gray-400 lg:flex-row lg:items-center lg:justify-between">
            <p>&copy; Furniture Hub {{ now()->year }}. All rights reserved</p>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <span>&bull; &nbsp;Designed by <a href="https://7needle.com/" target="_blank" rel="noopener noreferrer" class="font-semibold text-teal-500 transition hover:text-teal-400">7Needle</a></span>
                <a href="#" class="hover:text-white">&bull; &nbsp;Terms &amp; Conditions</a>
                <a href="#" class="hover:text-white">&bull; &nbsp;Privacy Policy</a>
                <a href="#" class="hover:text-white">&bull; &nbsp;Cookies</a>
            </div>
            @include('partials.payment-logos')
        </div>
    </div>
</footer>
