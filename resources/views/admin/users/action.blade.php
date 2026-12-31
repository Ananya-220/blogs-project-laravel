<div class="d-flex justify-content-center gap-2">

    @can('edit users')
        <button class="btn btn-sm btn-success editUserBtn"
            data-id="{{ $user->id }}"
            data-url="{{ route('users.edit', $user) }}">
            <i class="fa-solid fa-pen-to-square"></i>
        </button>
    @endcan

    @can('delete users')
        @if (auth()->id() != $user->id)
            <button class="btn btn-sm btn-danger deleteUserBtn"
                data-id="{{ $user->id }}"
                data-url="{{ route('users.delete', $user) }}">
                <i class="fa-solid fa-trash"></i>
            </button>
        @endif
    @endcan

</div>
