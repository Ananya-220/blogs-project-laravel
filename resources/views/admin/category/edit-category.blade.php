<div class="modal-header">
    <h5 class="modal-title">Edit Category</h5>

    <button type="button" class="btn-close" data-coreui-dismiss="modal">
    </button>
</div>

<form id="editCategoryForm" action="{{ route('category.update', $category) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">Category Name</label>

            <input type="text" name="name" class="form-control" value="{{ $category->name }}">

            <small class="text-danger error-name"></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status" class="form-select">
                <option value="1" {{ $category->status ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0" {{ !$category->status ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            <small class="text-danger error-status"></small>
        </div>

    </div>

    <div class="modal-footer">

        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

    </div>

</form>
