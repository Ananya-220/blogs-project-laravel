@props(['posts'])

<section class="posts-section">
    <div class="container">

        <div class="section-title">
            <h2>Latest Stories</h2>
            <p>Explore our latest articles and insights.</p>
        </div>

        <div class="row">

            @foreach ($posts as $post)
                <div class="col-md-6 col-lg-4 mb-4">

                    <article class="post-card">

                        <div class="post-image">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        </div>

                        <div class="post-content">

                            <span class="post-category">
                                {{ $post->category->name }}
                            </span>

                            <h3>
                                {{ $post->title }}
                            </h3>

                            <p>
                                {{ Str::limit(strip_tags($post->description), 120) }}
                            </p>

                            <a href="{{ route('post.show', $post) }}" class="primary-btn">
                                Read Article
                            </a>

                        </div>

                    </article>

                </div>
            @endforeach

        </div>

    </div>
</section>
