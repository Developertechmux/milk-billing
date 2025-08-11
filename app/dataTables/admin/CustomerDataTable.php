<?php

namespace App\DataTables\Admin;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;

class CustomerDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($row) {
                return view('admin.customers.partials.actions', compact('row'));
            });
    }

    public function query(Customer $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId($this->getTableId())
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0)
            ->buttons(['excel', 'csv', 'print', 'reset', 'reload']);
    }

    protected function getColumns(): array
    {
        return [
            ['data' => 'id', 'name' => 'id', 'title' => 'ID'],
            ['data' => 'name', 'name' => 'name', 'title' => 'Name'],
            ['data' => 'whatsapp', 'name' => 'whatsapp', 'title' => 'WhatsApp'],
            ['data' => 'address', 'name' => 'address', 'title' => 'Address'],
            ['data' => 'bill_type', 'name' => 'bill_type', 'title' => 'Bill Type'],
            ['data' => 'default_quantity', 'name' => 'default_quantity', 'title' => 'Daily MIlk'],
            ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function getTableId(): string
    {
        return 'customer-table';
    }
}