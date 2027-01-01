<x-admin.layout title="Posts">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="mb-0">Posts</h1>

        @if (auth()->user()->can('create posts'))
            <button class="btn btn-primary" data-coreui-toggle="offcanvas" data-coreui-target="#addPostOffcanvas">

                <i class="fa-solid fa-plus me-2"></i>
                Add Post

            </button>
        @endif

    </div>

    @if (auth()->user()->can('view posts'))
        <x-admin.table-card title="Posts Table">

            <div class="table-responsive">

                {!! $dataTable->table(['class' => 'table table-bordered']) !!}

            </div>

        </x-admin.table-card>
    @endif

    @if (auth()->user()->can('create posts'))

        <x-admin.offcanvas id="addPostOffcanvas" title="Add Post" data-show="{{ $errors->any() ? 'true' : 'false' }}">

            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Title
                    </label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter post title">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            <option value="1">Published</option>
                            <option value="0">Draft</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Category
                        </label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Featured Image
                    </label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Description
                    </label>
                    <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
                </div>


                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border" data-coreui-dismiss="offcanvas">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Post
                    </button>
                </div>

            </form>

        </x-admin.offcanvas>

    @endif

    @push('scripts')
        {!! $dataTable->scripts() !!}
    @endpush

</x-admin.layout>
