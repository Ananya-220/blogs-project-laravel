<x-frontend.layout title="Categories - Omnivibe">

    <section class="category-hero">
        <div class="container">
            <div class="category-hero-wrapper">

                <div class="category-hero-content">
                    <span class="section-tag">Explore topics</span>

                    <h1>Find stories that match your interests</h1>

                    <p>
                        Browse our categories and discover articles, ideas and insights
                        from the Omnivibe community.
                    </p>

                    <a href="#all-categories" class="primary-btn">Browse categories</a>
                </div>

                <div class="category-hero-visual">
                    <img src="{{ asset('images/category-hero.jpg') }}"
                        alt="People writing and publishing stories on a laptop">

                    <div class="category-badge category-badge-top">
                        <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                        Food
                    </div>

                    <div class="category-badge category-badge-bottom">
                        <i class="fa-solid fa-camera" aria-hidden="true"></i>
                        Stories
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="categories-page" id="all-categories">
        <div class="container">
            <div class="category-grid">

                @php
                    $icons = [
                        'Travel' => 'fa-solid fa-plane',
                        'Food' => 'fa-solid fa-utensils',
                        'Education' => 'fa-solid fa-graduation-cap',
                        'Business' => 'fa-solid fa-briefcase',
                        'Photography' => 'fa-solid fa-camera',
                        'Sports' => 'fa-solid fa-futbol',
                    ];
                @endphp

                @forelse ($categories as $category)
                    <a href="{{ route('frontend.posts', ['category' => $category->id]) }}" class="category-card">

                        <div class="category-top">
                            <div class="category-icon">
                                <i class="{{ $icons[$category->name] ?? ($category->icon ?: 'fa-solid fa-layer-group') }}"
                                    aria-hidden="true"></i>
                            </div>

                            <span class="category-count">
                                {{ $category->posts_count }}
                                {{ \Illuminate\Support\Str::plural('post', $category->posts_count) }}
                            </span>
                        </div>

                        <h2>{{ $category->name }}</h2>

                        <p>Stories, ideas and insights about {{ \Illuminate\Support\Str::lower($category->name) }}.</p>

                        <div class="category-link">
                            View posts
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </div>
                    </a>
                @empty
                    <p class="category-empty">No categories yet. Please check back soon.</p>
                @endforelse

            </div>
        </div>
    </section>

</x-frontend.layout>
