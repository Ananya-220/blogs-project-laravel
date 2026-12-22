<x-admin.layout title="Admin - Roles and Permissions">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-1">

        <h1 class="mb-0">
            Roles and Permissions
        </h1>

        <button id="addRole" class="btn btn-primary" data-url="{{ route('roles.create') }}">

            <i class="fa-solid fa-plus me-2"></i>
            Create Role

        </button>

    </div>

    {{-- Create Role Modal --}}
    <x-admin.modal id="createRoleModal" title="Create New Role" />

    {{-- Edit Role Modal --}}
    <x-admin.modal id="editRoleModal" title="Edit Role" />

    {{-- Delete Role Modal --}}
    <x-admin.modal id="deleteRoleModal" title="Delete Role" />

    {{-- Roles Cards --}}
    <div class="row g-4 mt-2">

        @foreach ($roles as $role)
            <div class="col-md-6 col-lg-4 col-xl-3">

                <x-admin.card :title="$role->name" :subtitle="$role->permissions->count() . ' Permissions'" icon="fa-solid fa-user-shield" color="primary">


                    <x-slot:actions>

                        <li>

                            <a href="#" class="dropdown-item assignPermissionBtn" data-id="{{ $role->id }}">

                                <i class="fa-solid fa-shield-halved me-2"></i>

                                Assign Permissions

                            </a>

                        </li>

                        <li>

                            <a href="#" class="dropdown-item editRoleBtn"
                                data-url="{{ route('roles.edit', $role->id) }}">

                                <i class="fa-solid fa-pen me-2"></i>
                                Edit

                            </a>

                        </li>

                        <li>

                            <a href="#" class="dropdown-item text-danger deleteRoleBtn"
                                data-url="{{ route('roles.delete', $role) }}">

                                <i class="fa-solid fa-trash me-2"></i>
                                Delete

                            </a>

                        </li>

                    </x-slot:actions>

                </x-admin.card>

            </div>
        @endforeach

    </div>

    {{-- Permission Section Loaded Through AJAX --}}
    <div id="permissionSection" class="mt-5"></div>

</x-admin.layout>
