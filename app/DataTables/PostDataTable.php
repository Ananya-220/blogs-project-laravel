<?php

namespace App\DataTables;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PostDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Post> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('image', function ($post) {
                if ($post->image) {
                    return '
            <div class="d-flex justify-content-center align-items-center">
                <img src="' . asset('storage/' . $post->image) . '"
                    class="table-image"
                    alt="Post Image">
            </div>';
                }

                return '-';
            })
            ->editColumn('category_id', function ($post) {
                return $post->category->name ?? '-';
            })
            ->editColumn('user_id', function ($post) {
                return $post->user->name ?? '-';
            })
            ->editColumn('status', function ($post) {
                return $post->badge;
            })
            ->editColumn('created_at', function ($post) {
                return $post->created_at->format('d-m-Y');
            })
            ->addColumn('action', function ($post) {
                $categories = Category::active()->get();
                return view('admin.posts.action', compact('post', 'categories'))->render();
            })
            ->rawColumns(['image', 'status', 'action'])
            ->setRowId('id');
    }


    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Post>
     */
    public function query(Post $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->with(['category', 'user'])
            ->whereHas('category', function ($query) {
                $query->active();
            })
            ->orderBy('id', 'asc');

        if (!Auth::user()->can('view all posts')) {
            $query->forUser(Auth::id());
        }

        return $query;
    }


    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('postTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print')
            ]);
    }


    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [

            Column::computed('DT_RowIndex')
                ->title('Sr. No.')
                ->addClass('text-center'),

            Column::make('image')
                ->title('Image')
                ->addClass('text-center align-middle'),

            Column::make('title')
                ->title('Title')
                ->addClass('text-center'),

            Column::make('category_id')
                ->title('Category')
                ->addClass('text-center'),

            Column::make('user_id')
                ->title('Author')
                ->addClass('text-center'),

            Column::make('status')
                ->title('Status')
                ->addClass('text-center'),

            Column::make('created_at')
                ->title('Created Date')
                ->addClass('text-center'),

            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),
        ];
    }


    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Post_' . date('YmdHis');
    }
}
