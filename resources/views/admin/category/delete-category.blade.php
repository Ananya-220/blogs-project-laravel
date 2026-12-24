<div class="modal-header">
    <h5 class="modal-title">Delete Category</h5>

    <button type="button" class="btn-close" data-coreui-dismiss="modal">
    </button>
</div>

<form id="deleteCategoryForm" action="{{ route('category.destroy', $category) }}" method="POST">

    @csrf
    @method('DELETE')

    <div class="modal-body">

        <p>
            Are you sure you want to delete
            <strong>{{ $category->name }}</strong>?
        </p>

    </div>

    <div class="modal-footer">

        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-danger">
            Delete
        </button>

    </div>

</form>
