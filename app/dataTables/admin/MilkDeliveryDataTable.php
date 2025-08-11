<?php

namespace App\DataTables\Admin;

use App\Models\MilkDelivery;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;

class MilkDeliveryDataTable  extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('customer_name', function ($row) {
                return optional($row->customer)->name;
            })
            ->addColumn('action', function ($row) {
                return view('admin.deliveries.partials.actions', compact('row'));
            });
    }

    public function query(MilkDelivery $model): QueryBuilder
    {
        return $model->newQuery()->with('customer');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId($this->getTableId())
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1, 'desc')
            ->buttons(['excel', 'csv', 'print', 'reset', 'reload']);
    }

    protected function getColumns(): array
    {
        return [
            ['data' => 'id', 'name' => 'id', 'title' => 'ID'],
            ['data' => 'customer_name', 'name' => 'customer.name', 'title' => 'Customer'],
            ['data' => 'date', 'name' => 'date', 'title' => 'Date'],
            ['data' => 'litres', 'name' => 'litres', 'title' => 'Litres'],
            ['data' => 'status', 'name' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function getTableId(): string
    {
        return 'milk-deliveries-table';
    }
}