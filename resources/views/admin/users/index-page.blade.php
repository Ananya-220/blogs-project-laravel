@if (auth()->user()->can('view users'))

    <x-admin.layout title="Users">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="mb-0">Users</h1>

            @if (auth()->user()->can('create users'))
                <button id="addUser" class="btn btn-primary" data-url="{{ route('users.create') }}">
                    <i class="fa-solid fa-plus me-2"></i>
                    Add User
                </button>
            @endif

        </div>

        @if (auth()->user()->can('create users'))
            <x-admin.modal id="createUserModal" title="Add User" size="modal-lg" />
        @endif

        @if (auth()->user()->can('edit users'))
            <x-admin.modal id="editUserModal" title="Edit User" size="modal-lg" />
        @endif

        @if (auth()->user()->can('view users'))
            <x-admin.modal id="viewUserModal" title="User Details" size="modal-lg" />
        @endif

        @if (auth()->user()->can('delete users'))
            <x-admin.modal id="deleteUserModal" title="Delete User" />
        @endif

        @if (auth()->user()->can('view users'))
            <x-admin.table-card title="Users Table">
                <div class="table-responsive">
                    {!! $dataTable->table(['class' => 'table table-bordered']) !!}
                </div>
            </x-admin.table-card>
        @endif

        @push('scripts')
            {!! $dataTable->scripts() !!}
        @endpush

    </x-admin.layout>

@endif
