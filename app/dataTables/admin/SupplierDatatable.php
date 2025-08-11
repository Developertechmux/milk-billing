<?php

namespace App\DataTables\Admin;

use App\DataTables\BaseDataTable;
use App\Models\Supplier;
use Yajra\DataTables\Html\Column;

class SupplierDataTable extends BaseDataTable
{
    protected function getUrl(): string
    {
        return route('admin.suppliers.index');
    }

    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($row) {
                return view('admin.suppliers.partials.actions', ['row' => $row]);
            })
            ->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param Supplier $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Supplier $model)
    {
        return $model->newQuery()->with('account');
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::make('id')->title(__('cruds.supplier.fields.id')),
            Column::make('name')->title(__('cruds.supplier.fields.name')),
            Column::make('vat_number')->title(__('cruds.supplier.fields.vat_number')),
            Column::make('contact_person')->title(__('cruds.supplier.fields.contact_person')),
            Column::make('email')->title(__('cruds.supplier.fields.email')),
            Column::make('phone')->title(__('cruds.supplier.fields.phone')),
            Column::make('cr_number')->title(__('cruds.supplier.fields.cr_number')),
            Column::make('cr_expiry_date')->title(__('cruds.supplier.fields.cr_number_expiry')),
            Column::computed('action')
            ->title(__('cruds.supplier.fields.action'))
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'suppliers_' . date('YmdHis');
    }
}
