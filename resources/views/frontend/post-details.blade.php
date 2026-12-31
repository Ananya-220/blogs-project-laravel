<x-frontend.layout title="Omnivibe - {{ $post->title }}">

    <x-frontend.navbar />

    @php
        $comments = $post->comments;
        $readingTime = max(1, ceil(str_word_count(strip_tags($post->description)) / 200));
    @endphp

    <section class="post-details-section">
        <div class="container">

            <article class="post-details-wrapper">

                <header class="post-hero">

                    <span class="post-category">
                        {{ $post->category?->name ?? 'Uncategorized' }}
                    </span>

                    <h1>{{ $post->title }}</h1>

                    <div class="post-author">

                        <div class="author-avatar">
                            {{ strtoupper(substr($post->user?->name ?? 'U', 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $post->user?->name ?? 'Unknown Author' }}</strong>

                            <small>
                                {{ $post->created_at->format('M d, Y') }}
                            </small>
                        </div>

                    </div>

                </header>

                <div class="post-cover">

                    <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/default-post.jpg') }}"
                        alt="{{ $post->title }}">

                </div>

                <div class="post-reading-area">

                    <div class="reading-time">
                        <i class="fa-regular fa-clock"></i>
                        {{ $readingTime }} min read
                    </div>

                    <div class="post-content">
                        {!! $post->description !!}
                    </div>

                </div>

            </article>

        </div>
    </section>

    <section class="comments-section">

        <div class="container">

            <div class="comments-box">

                <h3>
                    {{ $comments->count() }}
                    {{ Str::plural('Comment', $comments->count()) }}
                </h3>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @auth

                    <form action="{{ route('comments.store', $post) }}" method="POST" class="comment-form">

                        @csrf

                        <textarea name="comment" placeholder="Share your thoughts..." required>{{ old('comment') }}</textarea>

                        @error('comment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <button type="submit" class="primary-btn">
                            <i class="fa-solid fa-paper-plane me-1"></i>
                            Post Comment
                        </button>

                    </form>

                @else

                    <div class="login-comment">
                        Please
                        <a href="{{ route('login') }}">login</a>
                        to join the discussion.
                    </div>

                @endauth

                <div class="comments-list">

                    @forelse($comments->sortByDesc('created_at') as $comment)

                        <div class="comment-item">

                            <div class="comment-user">

                                <div class="comment-avatar">
                                    {{ strtoupper(substr($comment->user?->name ?? 'U', 0, 1)) }}
                                </div>

                                <div>

                                    <h5>
                                        {{ $comment->user?->name ?? 'Unknown User' }}
                                    </h5>

                                    <small>
                                        {{ $comment->created_at->diffForHumans() }}
                                    </small>

                                </div>

                            </div>

                            <p>
                                {{ $comment->comment }}
                            </p>

                        </div>

                    @empty

                        <p class="no-comment">
                            No comments yet. Be the first one!
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

    </section>

    <x-frontend.footer />

</x-frontend.layout>
