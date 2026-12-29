<div class="d-flex justify-content-center gap-2">

    @if (auth()->user()->can('edit categories'))
        <button class="btn btn-sm btn-success editCategoryBtn" data-id="{{ $category->id }}"
            data-url="{{ route('category.edit', $category) }}">
            <i class="fa-solid fa-pen-to-square"></i>
        </button>
    @endif

    @if (auth()->user()->can('delete categories'))
        <button class="btn btn-sm btn-danger deleteCategoryBtn" data-id="{{ $category->id }}"
            data-url="{{ route('category.delete', $category) }}">
            <i class="fa-solid fa-trash"></i>
        </button>
    @endif

</div>
