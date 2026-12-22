<form id="roleForm" action="{{ route('roles.store') }}" method="POST">
    @csrf

    <div class="modal-header">
        <h5 class="modal-title" id="createRoleModalLabel">
            Create New Role
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <label class="form-label">Role Name</label>

        <input type="text" name="name" class="form-control" placeholder="Enter role name">

        <small class="text-danger error-name"></small>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-primary">
            Create Role
        </button>
    </div>

</form>
