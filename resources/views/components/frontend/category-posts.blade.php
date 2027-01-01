<section class="categories-posts-section py-5">
    <div class="container">

        <div class="section-title text-center mb-5">
            <span class="section-tag">BROWSE BY CATEGORY</span>
            <h2>Discover Posts by Category</h2>
            <p>
                Explore articles organized into different topics and find what interests you the most.
            </p>
        </div>

        @php
            use Illuminate\Support\Str;
        @endphp

        @foreach ($categories as $category)
            <div class="category-block mb-5">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h3 class="mb-1">
                            {{ $category->name }}
                        </h3>

                        <small class="text-muted">
                            {{ $category->posts->count() }} Posts
                        </small>
                    </div>

                    <a href="#" class="btn btn-outline-primary rounded-pill">
                        View All
                    </a>

                </div>

                <div class="row">

                    @foreach ($category->posts as $post)
                        <div class="col-md-6 col-lg-4 mb-4">

                            <div class="card h-100 shadow-sm border-0 rounded-4">

                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top"
                                        style="height:220px;object-fit:cover;" alt="{{ $post->title }}">
                                @endif

                                <div class="card-body">

                                    <span class="badge bg-primary mb-2">
                                        {{ $category->name }}
                                    </span>

                                    <h5 class="card-title">
                                        <a href="{{ route('frontend.post.show', $post) }}"
                                            class="text-dark text-decoration-none">
                                            {{ Str::limit($post->title, 55) }}
                                        </a>
                                    </h5>

                                    <p class="text-muted mb-3">
                                        {{ Str::limit(strip_tags($post->content), 90) }}
                                    </p>

                                    <small class="text-muted">
                                        By {{ $post->user->name }}
                                        •
                                        {{ $post->created_at->format('d M Y') }}
                                    </small>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>
        @endforeach

    </div>
</section>
