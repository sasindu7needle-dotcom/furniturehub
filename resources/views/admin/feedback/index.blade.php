<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Reviews &amp; Questions | Furniture Hub Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f3f2] font-sans text-brand-dark antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        @include('admin.partials.sidebar', ['activePage' => 'feedback', 'showMobile' => false])
        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-gray-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:h-24 lg:px-10 xl:px-14">
                <div class="flex items-center gap-4"><div class="lg:hidden">@include('admin.partials.sidebar', ['activePage' => 'feedback', 'showDesktop' => false])</div><div><p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">Customer feedback</p><h1 class="mt-1 text-lg font-semibold sm:text-xl">Reviews &amp; Questions</h1></div></div>
                <a href="{{ route('shop') }}" target="_blank" rel="noopener noreferrer" class="text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500 hover:text-brand-orange">View shop &nearr;</a>
            </header>

            <main class="px-5 py-8 sm:px-8 lg:px-10 lg:py-12 xl:px-14">
                @if (session('status'))<div class="mb-6 border-l-2 border-emerald-500 bg-emerald-50 px-5 py-4 text-xs text-emerald-700" role="status">{{ session('status') }}</div>@endif
                @if ($errors->any())<div class="mb-6 border-l-2 border-red-500 bg-red-50 px-5 py-4 text-xs text-red-700" role="alert">{{ $errors->first() }}</div>@endif

                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="mb-3 flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.16em] text-gray-400 before:h-px before:w-8 before:bg-brand-orange">Moderation</p><h2 class="text-3xl font-medium tracking-[-0.035em]">Customer <span class="text-gray-400">conversations</span></h2><p class="mt-3 max-w-xl text-xs leading-6 text-gray-500">Approve genuine reviews and answer customer questions before publishing them on the Product Single page.</p></div>
                    @if ($product)<div class="flex items-center gap-3"><span class="text-[10px] uppercase tracking-wide text-gray-400">Filtered:</span><span class="rounded bg-brand-dark px-4 py-2.5 text-[10px] font-semibold text-white">{{ $product->name }}</span><a href="{{ route('admin.feedback.index') }}" class="text-[10px] font-semibold uppercase text-brand-orange">Clear</a></div>@endif
                </div>

                <div class="mb-8 grid gap-4 sm:grid-cols-4">
                    @foreach ([
                        ['label' => 'Reviews', 'value' => $reviews->count()],
                        ['label' => 'Pending reviews', 'value' => $reviews->where('is_approved', false)->count()],
                        ['label' => 'Questions', 'value' => $questions->count()],
                        ['label' => 'Awaiting answer', 'value' => $questions->whereNull('answer')->count()],
                    ] as $stat)
                        <article class="rounded border border-gray-200 bg-white p-5 shadow-sm"><p class="text-[9px] font-semibold uppercase tracking-[0.14em] text-gray-400">{{ $stat['label'] }}</p><p class="mt-5 text-3xl font-semibold tracking-[-0.04em]">{{ str_pad((string) $stat['value'], 2, '0', STR_PAD_LEFT) }}</p></article>
                    @endforeach
                </div>

                <div class="grid gap-8 2xl:grid-cols-2">
                    <section class="min-w-0 overflow-hidden rounded border border-gray-200 bg-white shadow-sm">
                        <header class="border-b border-gray-200 px-5 py-5 sm:px-7"><p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Product ratings</p><h3 class="mt-2 text-xl font-medium">Reviews</h3></header>
                        @forelse ($reviews as $review)
                            <article class="border-b border-gray-200 px-5 py-6 last:border-b-0 sm:px-7">
                                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                    <div><p class="text-sm font-semibold">{{ $review->name }}</p><p class="mt-1 text-[10px] text-gray-400">{{ $review->email }} / {{ $review->created_at->format('d M Y, H:i') }}</p></div>
                                    <span class="rounded-full px-2.5 py-1 text-[9px] font-semibold uppercase {{ $review->is_approved ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $review->is_approved ? 'Published' : 'Pending' }}</span>
                                </div>
                                <a href="{{ route('product.show', $review->product) }}" target="_blank" rel="noopener noreferrer" class="mb-4 block text-[10px] font-semibold uppercase tracking-wide text-brand-orange">{{ $review->product->name }} / {{ $review->product->category->name }} &nearr;</a>
                                <p class="mb-3 tracking-[0.12em] text-amber-400" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}<span class="text-gray-200">{{ str_repeat('★', 5 - $review->rating) }}</span></p>
                                @if ($review->title)<h4 class="mb-2 font-semibold">{{ $review->title }}</h4>@endif
                                <p class="text-xs leading-6 text-gray-500">{{ $review->body }}</p>
                                <div class="mt-5 flex gap-2 border-t border-gray-200 pt-5">
                                    @unless ($review->is_approved)<form action="{{ route('admin.feedback.reviews.approve', $review) }}" method="post">@csrf @method('PATCH')<button class="h-10 bg-brand-orange px-5 text-[9px] font-semibold uppercase tracking-wide text-white">Approve &amp; publish</button></form>@endunless
                                    <form action="{{ route('admin.feedback.reviews.destroy', $review) }}" method="post" data-confirm="Delete this review permanently?">@csrf @method('DELETE')<button class="h-10 border border-red-200 px-5 text-[9px] font-semibold uppercase tracking-wide text-red-600 hover:bg-red-600 hover:text-white">Delete</button></form>
                                </div>
                            </article>
                        @empty
                            <div class="px-6 py-16 text-center"><p class="font-medium">No reviews yet.</p><p class="mt-2 text-xs text-gray-500">New customer reviews will appear here for approval.</p></div>
                        @endforelse
                    </section>

                    <section class="min-w-0 overflow-hidden rounded border border-gray-200 bg-white shadow-sm">
                        <header class="border-b border-gray-200 px-5 py-5 sm:px-7"><p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Product support</p><h3 class="mt-2 text-xl font-medium">Questions</h3></header>
                        @forelse ($questions as $question)
                            <article class="border-b border-gray-200 px-5 py-6 last:border-b-0 sm:px-7">
                                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                    <div><p class="text-sm font-semibold">{{ $question->name }}</p><p class="mt-1 text-[10px] text-gray-400">{{ $question->email }} / {{ $question->created_at->format('d M Y, H:i') }}</p></div>
                                    <span class="rounded-full px-2.5 py-1 text-[9px] font-semibold uppercase {{ $question->is_approved && $question->answer ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $question->is_approved && $question->answer ? 'Answered' : 'Awaiting answer' }}</span>
                                </div>
                                <a href="{{ route('product.show', $question->product) }}" target="_blank" rel="noopener noreferrer" class="mb-4 block text-[10px] font-semibold uppercase tracking-wide text-brand-orange">{{ $question->product->name }} / {{ $question->product->category->name }} &nearr;</a>
                                <p class="rounded bg-[#f1f3f2] px-4 py-4 text-xs leading-6 text-gray-600"><strong class="mr-2 text-brand-dark">Q.</strong>{{ $question->question }}</p>
                                <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:items-end"><form action="{{ route('admin.feedback.questions.answer', $question) }}" method="post" class="min-w-0 flex-1">@csrf @method('PATCH')<label for="answer-{{ $question->id }}" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-400">Admin answer</label><textarea id="answer-{{ $question->id }}" name="answer" required minlength="3" maxlength="2000" rows="4" class="w-full border border-gray-300 px-4 py-3 text-xs leading-6 outline-none focus:border-brand-orange" placeholder="Write a clear answer for the customer...">{{ old('answer', $question->answer) }}</textarea><button class="mt-3 h-10 bg-brand-orange px-5 text-[9px] font-semibold uppercase tracking-wide text-white">{{ $question->answer ? 'Update answer' : 'Answer & publish' }}</button></form><form action="{{ route('admin.feedback.questions.destroy', $question) }}" method="post" data-confirm="Delete this question permanently?">@csrf @method('DELETE')<button class="h-10 border border-red-200 px-5 text-[9px] font-semibold uppercase tracking-wide text-red-600 hover:bg-red-600 hover:text-white">Delete</button></form></div>
                            </article>
                        @empty
                            <div class="px-6 py-16 text-center"><p class="font-medium">No questions yet.</p><p class="mt-2 text-xs text-gray-500">Customer questions will appear here for your answer.</p></div>
                        @endforelse
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
