<form id="deleteUserForm" action="{{ route('users.destroy', $user) }}" method="POST">

    @csrf
    @method('DELETE')

    <div class="modal-header px-4 py-3">

        <h5 class="modal-title">
            Delete User
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>

    </div>

    <div class="modal-body p-4">

        <p class="mb-0">
            Are you sure you want to delete
            <strong>{{ $user->name }}</strong>?
        </p>

    </div>

    <div class="modal-footer px-4 py-3">

        <button type="button" class="btn btn-light border" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-danger">
            Delete
        </button>

    </div>

</form>
