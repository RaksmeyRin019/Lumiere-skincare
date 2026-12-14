
<section class="bg-[#F0EFE9] py-20">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <p class="text-xs tracking-[0.3em] text-[#829078]">
            CUSTOMER EXPERIENCES
        </p>

        <h2 class="mt-4 font-serif text-4xl text-[#354A3D]">
            Customer Reviews
        </h2>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse($reviews as $review)

                <article class="bg-white p-7">

                    <div class="text-[#B28B52]">

                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $review->rating ? '★' : '☆' }}
                        @endfor

                    </div>

                    @if($review->title)

                        <h3 class="mt-4 font-serif text-xl text-[#354A3D]">
                            {{ $review->title }}
                        </h3>

                    @endif

                    <p class="mt-3 text-sm leading-7 text-[#777B70]">
                        {{ $review->comment }}
                    </p>

                    <div class="mt-6 border-t border-[#EAE8E1] pt-4">

                        <p class="text-sm font-semibold text-[#354A3D]">
                            {{ $review->user?->name ?? 'Customer' }}
                        </p>

                        <p class="mt-1 text-xs text-[#999]">
                            {{ $review->created_at->format('d M Y') }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="col-span-full bg-white p-10 text-center">

                    <h3 class="font-serif text-2xl text-[#354A3D]">
                        Be the first to review this product
                    </h3>

                    <p class="mt-3 text-sm text-[#85877F]">
                        Customer reviews will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $reviews->links() }}
        </div>

        {{-- Review Form --}}
        <div class="mt-12 bg-white p-8">

            <h3 class="font-serif text-2xl text-[#354A3D]">
                Write a Review
            </h3>

            @auth

                @if($customerReview)

                    <p class="mt-4 text-sm text-[#85877F]">
                        You have already submitted a review.
                        Current status:

                        <span class="font-semibold">
                            {{ ucfirst($customerReview->status) }}
                        </span>
                    </p>

                @else

                    <form
                        method="POST"
                        action="{{ route('storefront.reviews.store', $product) }}"
                        class="mt-6 space-y-5"
                    >

                        @csrf

                        <div>

                            <label class="mb-2 block text-sm text-[#354A3D]">
                                Your Rating
                            </label>

                            <select
                                name="rating"
                                required
                                class="w-full border border-[#DDDCD3] px-4 py-3 text-sm"
                            >

                                <option value="">Select rating</option>
                                <option value="5" @selected(old('rating') == 5)>★★★★★ - Excellent</option>
                                <option value="4" @selected(old('rating') == 4)>★★★★ - Very Good</option>
                                <option value="3" @selected(old('rating') == 3)>★★★ - Good</option>
                                <option value="2" @selected(old('rating') == 2)>★★ - Fair</option>
                                <option value="1" @selected(old('rating') == 1)>★ - Poor</option>

                            </select>

                            @error('rating')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <div>

                            <label class="mb-2 block text-sm text-[#354A3D]">
                                Review Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                maxlength="255"
                                class="w-full border border-[#DDDCD3] px-4 py-3 text-sm"
                                placeholder="Write a short title"
                            >

                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <div>

                            <label class="mb-2 block text-sm text-[#354A3D]">
                                Your Review
                            </label>

                            <textarea
                                name="comment"
                                rows="5"
                                maxlength="3000"
                                class="w-full border border-[#DDDCD3] px-4 py-3 text-sm"
                                placeholder="Share your experience with this product"
                            >{{ old('comment') }}</textarea>

                            @error('comment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <button
                            type="submit"
                            class="bg-[#354A3D] px-8 py-4 text-xs uppercase tracking-widest text-white hover:bg-[#26372D]"
                        >
                            Submit Review
                        </button>

                    </form>

                @endif

            @else

                <p class="mt-4 text-sm text-[#85877F]">
                    Please log in to submit a product review.
                </p>

                <a
                    href="{{ route('login') }}"
                    class="mt-4 inline-block bg-[#354A3D] px-8 py-4 text-xs uppercase tracking-widest text-white"
                >
                    Login
                </a>

            @endauth

        </div>

    </div>

</section>
