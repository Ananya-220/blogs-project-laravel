<div class="card">

    <div class="card-header">
        <h5 class="mb-0">
            Assign Permissions - {{ $role->name }}
        </h5>
    </div>


    <div class="card-body">


        <form action="{{ route('roles.permissions.update', $role->id) }}" method="POST">

            @csrf
            @method('PUT')


            <table class="table">

                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Permissions</th>
                    </tr>
                </thead>


                <tbody>

                    @foreach ($permissions as $module => $modulePermissions)
                        <tr>

                            <td>
                                {{ ucfirst($module) }}
                            </td>


                            <td>

                                @foreach ($modulePermissions as $permission)
                                    <label class="me-4">

                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                            @checked($role->hasPermissionTo($permission->name))>

                                        {{ ucfirst($permission->name) }}

                                    </label>
                                @endforeach

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>


            <button class="btn btn-primary">
                Save Permissions
            </button>


        </form>


    </div>

</div>
