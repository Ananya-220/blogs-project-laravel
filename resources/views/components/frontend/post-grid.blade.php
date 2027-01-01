@props(['posts', 'title' => null, 'subtitle' => null])

<section class="posts-section">
    <div class="container">

        @if ($title)
            <div class="section-title">
                <h2>{{ $title }}</h2>
                <p>{{ $subtitle }}</p>
            </div>
        @endif

        <div class="row">

            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4 mb-4">

                    <article class="post-card">

                        <div class="post-image">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        </div>

                        <div class="post-content">

                            <span class="post-category">
                                {{ $post->category->name }}
                            </span>

                            <h3>{{ $post->title }}</h3>

                            <p>
                                {{ Str::limit(strip_tags($post->description), 120) }}
                            </p>

                            <a href="{{ route('frontend.post.show', $post) }}" class="primary-btn">
                                Read Article
                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12 text-center">
                    <h4>No posts found.</h4>
                </div>
            @endforelse

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('frontend.posts') }}" class="view-posts-btn">
                View All Posts
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>
