<div class="d-flex justify-content-center gap-2">

    @can('edit comments')
        <button class="btn btn-sm btn-success editCommentBtn"
            data-id="{{ $comment->id }}"
            data-url="{{ route('comments.edit', $comment) }}">
            <i class="fa-solid fa-pen-to-square"></i>
        </button>
    @endcan


    @can('delete comments')
        <button class="btn btn-sm btn-danger deleteCommentBtn"
            data-id="{{ $comment->id }}"
            data-url="{{ route('comments.delete', $comment) }}">
            <i class="fa-solid fa-trash"></i>
        </button>
    @endcan

</div>
