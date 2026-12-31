<form id="userForm" action="{{ route('users.store') }}" method="POST">

    @csrf

    <div class="modal-header px-4 py-3">

        <h5 class="modal-title">
            Create New User
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>

    </div>

    <div class="modal-body p-4">

        <div class="mb-4">

            <label for="name" class="form-label fw-semibold">
                Name
            </label>

            <input type="text" name="name" id="name" class="form-control" placeholder="Enter user name">

            <small class="text-danger error-name d-block mt-1"></small>

        </div>

        <div class="mb-4">

            <label for="email" class="form-label fw-semibold">
                Email
            </label>

            <input type="email" name="email" id="email" class="form-control" placeholder="Enter email">

            <small class="text-danger error-email d-block mt-1"></small>

        </div>

        <div class="mb-4">

            <label for="password" class="form-label fw-semibold">
                Password
            </label>

            <input type="password" name="password" id="password" class="form-control" placeholder="Enter password">

            <small class="text-danger error-password d-block mt-1"></small>

        </div>

        <div class="mb-4">

            <label for="password_confirmation" class="form-label fw-semibold">
                Confirm Password
            </label>

            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                placeholder="Confirm password">

        </div>

        <div class="mb-3">

            <label for="role" class="form-label fw-semibold">
                Role
            </label>

            <select name="role" id="role" class="form-select">
                <option value="">Select Role</option>

                @foreach ($roles as $role)
                    <option value="{{ $role->name }}">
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
            Create User
        </button>

    </div>

</form>
