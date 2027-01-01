@props(['featuredPost'])

<section class="featured-section">

    <div class="container">

        <div class="section-title">
            <h2>Featured Story</h2>
            <p>Discover our latest story from Omnivibe.</p>
        </div>


        <div class="featured-wrapper">

            <div class="featured-image">

                <img src="{{ asset('storage/' . $featuredPost->image) }}" alt="{{ $featuredPost->title }}">

            </div>


            <div class="featured-content">

                <span class="featured-category">
                    {{ $featuredPost->category->name }}
                </span>


                <h2>
                    {{ $featuredPost->title }}
                </h2>


                <p>
                    {{ Str::limit(strip_tags($featuredPost->description), 180) }}
                </p>


                <div class="featured-meta">

                    <span>
                        By {{ $featuredPost->user->name }}
                    </span>

                    <span>•</span>

                    <span>
                        {{ $featuredPost->created_at->format('M d, Y') }}
                    </span>

                </div>


                <a href="{{ route('frontend.post.show', $featuredPost) }}" class="primary-btn">
                    Read Article
                </a>


            </div>

        </div>

    </div>

</section>
