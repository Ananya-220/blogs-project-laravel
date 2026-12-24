<form id="categoryForm" action="{{ route('category.store') }}" method="POST">

    @csrf

    <div class="modal-header px-4 py-3">

        <h5 class="modal-title">
            Create New Category
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal">
        </button>

    </div>

    <div class="modal-body p-4">

        <div class="mb-4">

            <label for="name" class="form-label fw-semibold">
                Category Name
            </label>

            <input type="text" id="name" name="name" class="form-control" placeholder="Enter category name">

            <small class="text-danger error-name d-block mt-1"></small>

        </div>

        <div class="mb-3">

            <label for="status" class="form-label fw-semibold">
                Status
            </label>

            <select id="status" name="status" class="form-select">
                <option value="">Select Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>

            <small class="text-danger error-status d-block mt-1"></small>

        </div>

    </div>

    <div class="modal-footer px-4 py-3">

        <button type="button" class="btn btn-light border" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-primary px-4">
            Create Category
        </button>

    </div>

</form>
