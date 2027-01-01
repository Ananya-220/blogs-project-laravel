<section class="hero-section">
    <div class="container">

        <div class="hero-wrapper">

            <div class="hero-content">

                <span class="hero-tag">
                    ✨ Welcome to Omnivibe
                </span>

                <h1>
                    Stories That Inspire.
                    <span>Ideas That Stay.</span>
                </h1>

                <p>
                    Discover thoughtful articles, creative insights, technology,
                    lifestyle, and stories crafted to inform, inspire, and connect.
                </p>

                <div class="hero-actions">

                    <a href="{{ route('frontend.posts') }}" class="primary-btn">
                        Explore Articles
                    </a>

                    @guest
                        <a href="{{ route('register') }}" class="outline-btn">
                            Join Omnivibe
                        </a>
                    @endguest

                </div>

                <div class="hero-stats">

                    <div>
                        <strong>{{ \App\Models\Post::where('status', 1)->count() }}+</strong>
                        <span>Articles</span>
                    </div>

                    <div>
                        <strong>10+</strong>
                        <span>Categories</span>
                    </div>

                    <div>
                        <strong>100+</strong>
                        <span>Readers</span>
                    </div>

                </div>

            </div>


            <div class="hero-image">

                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=900" alt="Writing">

                <div class="floating-card">

                    <span>
                        Latest Story
                    </span>

                    <h4>
                        Ideas shaping the future
                    </h4>

                    <p>
                        Explore fresh perspectives from our writers.
                    </p>

                </div>

            </div>

        </div>

    </div>
</section>
