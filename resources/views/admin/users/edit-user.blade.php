<form id="editUserForm" action="{{ route('users.update', $user) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="modal-header px-4 py-3">

        <h5 class="modal-title">
            Edit User
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>

    </div>

    <div class="modal-body p-4">

        <div class="mb-4">

            <label for="name" class="form-label fw-semibold">
                Name
            </label>

            <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}">

            <small class="text-danger error-name d-block mt-1"></small>

        </div>

        <div class="mb-4">

            <label for="email" class="form-label fw-semibold">
                Email
            </label>

            <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}">

            <small class="text-danger error-email d-block mt-1"></small>

        </div>

        <div class="mb-3">

            <label for="role" class="form-label fw-semibold">
                Role
            </label>

            <select name="role" id="role" class="form-select">

                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach

            </select>

            <small class="text-danger error-role d-block mt-1"></small>

        </div>

    </div>

    <div class="modal-footer px-4 py-3">

        <button type="button" class="btn btn-light border" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-primary px-4">
            Update User
        </button>

    </div>

</form>
