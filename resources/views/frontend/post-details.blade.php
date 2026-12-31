<x-frontend.layout title="Omnivibe - Post Details">

    <x-frontend.navbar />

    <section class="post-details-section">

        <div class="container">

            <article class="post-details-wrapper">

                <header class="post-hero">

                    <span class="post-category">
                        {{ $post->category->name }}
                    </span>

                    <h1>
                        {{ $post->title }}
                    </h1>

                    <div class="post-author">

                        <div class="author-avatar">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $post->user->name }}</strong>
                            <small>
                                {{ $post->created_at->format('M d, Y') }}
                            </small>
                        </div>

                    </div>

                </header>


                <div class="post-cover">

                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">

                </div>


                <div class="post-reading-area">

                    <div class="reading-time">
                        <i class="fa-regular fa-clock"></i>
                        5 min read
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
                    {{ $post->comments->count() }} Comments
                </h3>


                @auth

                    <form action="{{ route('comments.store', $post) }}" method="POST" class="comment-form">

                        @csrf

                        <textarea name="comment" placeholder="Share your thoughts..." required>{{ old('comment') }}</textarea>


                        @error('comment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        <button class="primary-btn">
                            Post Comment
                        </button>


                    </form>
                @else
                    <div class="login-comment">
                        Please
                        <a href="{{ route('login') }}">
                            login
                        </a>
                        to join the discussion.
                    </div>


                @endauth



                <div class="comments-list">

                    @forelse($post->comments as $comment)
                        <div class="comment-item">

                            <div class="comment-user">

                                <div class="comment-avatar">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>


                                <div>
                                    <h5>
                                        {{ $comment->user->name }}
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
