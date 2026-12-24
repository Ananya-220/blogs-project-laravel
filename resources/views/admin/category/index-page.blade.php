<x-admin.layout title="Admin - Category">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="mb-0">Category</h1>

        <button id="addCategory" class="btn btn-primary" data-url="{{ route('category.create') }}">
            <i class="fa-solid fa-plus me-2"></i>
            Add Category
        </button>

    </div>

    <x-admin.modal id="createCategoryModal" title="Add Category" size="modal-lg" />

    <x-admin.modal id="editCategoryModal" title="Edit Category" size="modal-lg" />

    <x-admin.modal id="deleteCategoryModal" title="Delete Category" />

    <x-admin.table-card title="Categories Table">

        <div class="table-responsive">

            {!! $dataTable->table(['class' => 'table table-bordered']) !!}

        </div>

    </x-admin.table-card>

    @push('scripts')
        {!! $dataTable->scripts() !!}
    @endpush

</x-admin.layout>
