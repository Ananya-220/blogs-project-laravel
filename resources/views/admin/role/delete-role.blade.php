<div class="modal-header">
    <h5 class="modal-title">Delete Role</h5>

    <button type="button"
            class="btn-close"
            data-coreui-dismiss="modal"></button>
</div>

<div class="modal-body">

    <p>
        Are you sure you want to delete
        <strong>{{ $role->name }}</strong>?
    </p>

</div>

<div class="modal-footer">

    <button type="button"
            class="btn btn-secondary"
            data-coreui-dismiss="modal">
        Cancel
    </button>

    <form id="deleteRoleForm"
          action="{{ route('roles.destroy', $role) }}"
          method="POST">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">
            Delete
        </button>

    </form>

</div>
