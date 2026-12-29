@if (auth()->user()->can(['create categories', 'view categories']))

    <x-admin.layout title="Category">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="mb-0">Category</h1>

            @if (auth()->user()->can('create categories'))
                <button id="addCategory" class="btn btn-primary" data-url="{{ route('category.create') }}">
                    <i class="fa-solid fa-plus me-2"></i>
                    Add Category
                </button>
            @endif

        </div>

        @if (auth()->user()->can('create categories'))
            <x-admin.modal id="createCategoryModal" title="Add Category" size="modal-lg" />
        @endif

        @if (auth()->user()->can('edit categories'))
            <x-admin.modal id="editCategoryModal" title="Edit Category" size="modal-lg" />
        @endif

        @if (auth()->user()->can('delete categories'))
            <x-admin.modal id="deleteCategoryModal" title="Delete Category" />
        @endif

        @if (auth()->user()->can('view categories'))
            <x-admin.table-card title="Categories Table">
                <div class="table-responsive">
                    {!! $dataTable->table(['class' => 'table table-bordered']) !!}
                </div>
            </x-admin.table-card>
        @endif

        @push('scripts')
            {!! $dataTable->scripts() !!}
        @endpush

    </x-admin.layout>
    
@endif
