@if (auth()->user()->can('view comments'))

    <x-admin.layout title="Comments">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Comments</h1>
        </div>

        @can('edit comments')
            <x-admin.modal id="editCommentModal" title="Update Comment Status" size="modal-lg" />
        @endcan

        @can('delete comments')
            <x-admin.modal id="deleteCommentModal" title="Delete Comment" />
        @endcan

        <x-admin.table-card title="Comments Table">

            <div class="table-responsive">
                {!! $dataTable->table(['class' => 'table table-bordered']) !!}
            </div>

        </x-admin.table-card>

        @push('scripts')
            {!! $dataTable->scripts() !!}
        @endpush

    </x-admin.layout>

@endif
