<div class="modal-header">
    <h5 class="modal-title">Edit Role</h5>

    <button type="button"
            class="btn-close"
            data-coreui-dismiss="modal"></button>
</div>

<form id="editRoleForm"
      action="{{ route('roles.update', $role->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="modal-body">

        <div class="mb-3">

            <label class="form-label">Role Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $role->name }}">

            <span class="text-danger error-name"></span>

        </div>

    </div>

    <div class="modal-footer">

        <button type="button"
                class="btn btn-secondary"
                data-coreui-dismiss="modal">
            Cancel
        </button>

        <button class="btn btn-primary">
            Update
        </button>

    </div>

</form>
