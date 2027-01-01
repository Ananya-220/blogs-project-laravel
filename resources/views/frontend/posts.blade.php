<x-frontend.layout title="Posts - Omnivibe">

    <!-- Blog Hero -->
    <section class="blog-hero">

        <div class="container">

            <div class="blog-hero-content">

                <span class="section-tag">
                    OUR BLOG
                </span>

                <h1>
                    Discover Stories & Ideas
                </h1>

                <p>
                    Explore insightful articles, practical guides, and inspiring stories across different topics.
                    Stay updated with the latest content from Omnivibe.
                </p>

                <div class="blog-search">

                    <form action="{{ route('frontend.posts') }}" method="GET">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search articles...">

                        <button type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>

                    </form>

                </div>

                <div class="blog-categories">

                    <a href="{{ route('frontend.posts', [
                        'search' => request('search'),
                    ]) }}"
                        class="{{ request()->filled('category') ? '' : 'active' }}">

                        All

                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('frontend.posts', [
                            'category' => $category->id,
                            'search' => request('search'),
                        ]) }}"
                            class="{{ request('category') == $category->id ? 'active' : '' }}">

                            {{ $category->name }}

                            <span>{{ $category->posts_count }}</span>

                        </a>
                    @endforeach
                </div>

            </div>

        </div>

    </section>

    <!-- Blog Posts -->
    <x-frontend.blog-posts :posts="$posts" />

</x-frontend.layout>
