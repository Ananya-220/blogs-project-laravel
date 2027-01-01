@props(['posts'])

<section class="blog-posts-section">

    <div class="container">

        <div class="row g-4">

            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">

                    <a href="{{ route('frontend.post.show', $post) }}" class="blog-card">

                        <div class="blog-card-image">

                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">

                            <span class="blog-category">
                                {{ $post->category->name }}
                            </span>

                        </div>

                        <div class="blog-card-content">

                            <h3>
                                {{ $post->title }}
                            </h3>

                            <p>
                                {{ Str::limit(strip_tags($post->description), 110) }}
                            </p>

                            <div class="blog-card-meta">

                                <div>
                                    <i class="fa-solid fa-user"></i>
                                    {{ $post->user->name }}
                                </div>

                                <div>
                                    <i class="fa-solid fa-calendar"></i>
                                    {{ $post->created_at->format('d M Y') }}
                                </div>

                            </div>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <h3>No articles found.</h3>

                </div>
            @endforelse

        </div>

        <div class="mt-5 d-flex justify-content-center">

            {{ $posts->links() }}

        </div>

    </div>

</section>
