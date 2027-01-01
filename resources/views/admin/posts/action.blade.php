<div class="dropdown dropstart text-center">

    <button class="btn btn-sm rounded-circle" type="button" data-coreui-toggle="dropdown">
        <i class="fa-solid fa-ellipsis-vertical text-body"></i>
    </button>

    <ul class="dropdown-menu">

        <li>
            <button class="dropdown-item" data-coreui-toggle="offcanvas" data-coreui-target="#viewPost{{ $post->id }}">
                <i class="fa-solid fa-eye me-2 text-info"></i>
                View
            </button>
        </li>

        <li>
            <button class="dropdown-item" data-coreui-toggle="offcanvas"
                data-coreui-target="#editPost{{ $post->id }}">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>
                Edit
            </button>
        </li>

        <li>
            <button class="dropdown-item" data-coreui-toggle="offcanvas"
                data-coreui-target="#deletePost{{ $post->id }}">
                <i class="fa-solid fa-trash me-2 text-danger"></i>
                Delete
            </button>
        </li>

    </ul>

</div>

@if (auth()->user()->can('view posts'))
    <x-admin.offcanvas id="viewPost{{ $post->id }}" title="View Post">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label><strong>Title</strong></label>
                <p>{{ $post->title }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label><strong>Category</strong></label>
                <p>{{ $post->category->name ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label><strong>Author</strong></label>
                <p>{{ $post->user->name ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label><strong>Status</strong></label>
                <p>{!! $post->badge !!}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label><strong>Created Date</strong></label>
                <p>{{ $post->created_at->format('d-m-Y') }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label><strong>Description</strong></label>
                <p>{{ $post->description }}</p>
            </div>

            <div class="col-6">
                <label><strong>Featured Image</strong></label>
                <br>
                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image"
                        class="img-fluid rounded border mt-2" style="max-height:200px;">
                @else
                    <p style="color:red;">
                        No image uploaded
                    </p>
                @endif
            </div>

        </div>

    </x-admin.offcanvas>
@endif

@if (auth()->user()->can('edit posts'))
    <x-admin.offcanvas id="editPost{{ $post->id }}" title="Edit Post">

        <div class="text-start">

            <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Title</strong>
                    </label>
                    <input type="text" name="title" value="{{ $post->title }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Category</strong>
                    </label>
                    <select name="category_id" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Status</strong>
                    </label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>
                            Published
                        </option>
                        <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Description</strong>
                    </label>
                    <textarea name="description" id="description" class="form-control">{{ $post->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Current Image</strong>
                    </label>
                    <br>
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded border"
                            style="max-height:200px;">
                    @else
                        <p class="text-danger">
                            No image uploaded
                        </p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <strong>Upload New Image</strong>
                    </label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update Post
                    </button>
                </div>

            </form>

        </div>

    </x-admin.offcanvas>
@endif

@if (auth()->user()->can('delete posts'))
    <x-admin.offcanvas id="deletePost{{ $post->id }}" title="Delete Post">

        <div class="text-start">

            <p class="mb-4">
                Are you sure you want to delete this post?
            </p>

            <div class="border rounded p-3 mb-4">
                <strong>
                    {{ $post->title }}
                </strong>
                <br>
                <small class="text-body-secondary">
                    {{ $post->category->name ?? '-' }}
                </small>
            </div>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST">

                @csrf
                @method('DELETE')


                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border" data-coreui-dismiss="offcanvas">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </div>

            </form>

        </div>


    </x-admin.offcanvas>
@endif
