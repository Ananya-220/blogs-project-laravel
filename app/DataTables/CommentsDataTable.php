<?php

namespace App\DataTables;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CommentsDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('user', function ($comment) {
                return $comment->user->name ?? '-';
            })
            ->addColumn('post', function ($comment) {
                return $comment->post->title ?? '-';
            })
            ->addColumn('status', function ($comment) {
                return $comment->badge;
            })
            ->addColumn('action', function ($comment) {
                return view('admin.comments.action', compact('comment'));
            })
            ->editColumn('created_at', function ($comment) {
                return $comment->created_at->format('d M Y');
            })
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }


    public function query(Comment $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['user', 'post']);
    }


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('commentsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0 , 'asc')
            ->selectStyleSingle();
    }


    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('ID')
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),

            Column::make('comment')
                ->title('Comment')
                ->addClass('text-center'),

            Column::computed('user')
                ->title('User')
                ->addClass('text-center'),

            Column::computed('post')
                ->title('Post')
                ->addClass('text-center'),

            Column::computed('status')
                ->title('Status')
                ->addClass('text-center'),

            Column::make('created_at')
                ->title('Added On')
                ->addClass('text-center'),

            Column::computed('action')
                ->title('Action')
                ->addClass('text-center')
                ->exportable(false)
                ->printable(false)
                ->width(100),

        ];
    }


    protected function filename(): string
    {
        return 'Comments_' . date('YmdHis');
    }
}
