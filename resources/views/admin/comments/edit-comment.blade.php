<form id="editCommentForm" action="{{ route('comments.update', $comment) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="modal-header px-4 py-3">

        <h5 class="modal-title">
            Update Comment Status
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="modal">
        </button>

    </div>


    <div class="modal-body p-4">

        <div class="mb-3">

            <label class="form-label fw-semibold">
                User
            </label>

            <p class="mb-0">
                {{ $comment->user->name }}
            </p>

        </div>


        <div class="mb-3">

            <label class="form-label fw-semibold">
                Post
            </label>

            <p class="mb-0">
                {{ $comment->post->title }}
            </p>

        </div>


        <div class="mb-4">

            <label class="form-label fw-semibold">
                Comment
            </label>

            <p class="border rounded p-3 mb-0">
                {{ $comment->comment }}
            </p>

        </div>


        <div class="mb-3">

            <label for="status" class="form-label fw-semibold">
                Status
            </label>

            <select name="status" id="status" class="form-select">

                <option value="pending" {{ $comment->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="approved" {{ $comment->status == 'approved' ? 'selected' : '' }}>
                    Approved
                </option>

                <option value="rejected" {{ $comment->status == 'rejected' ? 'selected' : '' }}>
                    Rejected
                </option>

            </select>

            <small class="text-danger error-status d-block mt-1"></small>

        </div>

    </div>


    <div class="modal-footer px-4 py-3">

        <button type="button" class="btn btn-light border" data-coreui-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

    </div>

</form>
