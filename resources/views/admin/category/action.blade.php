<div class="d-flex justify-content-center gap-2">

    <button class="btn btn-sm btn-success editCategoryBtn" data-id="{{ $category->id }}"
        data-url="{{ route('category.edit', $category) }}">
        <i class="fa-solid fa-pen-to-square"></i>
    </button>

    <button class="btn btn-sm btn-danger deleteCategoryBtn" data-id="{{ $category->id }}"
        data-url="{{ route('category.delete', $category) }}">
        <i class="fa-solid fa-trash"></i>
    </button>

</div>
