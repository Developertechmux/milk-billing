<?php

namespace App\DataTables\Admin;

use App\Models\Bill;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Carbon\Carbon;

class BillDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('customer', function ($row) {
                return optional($row->customer)->name ?? 'N/A';
            })
            ->addColumn('billing_month', function ($row) {
                $start = Carbon::parse($row->start_date)->format('M Y');
                $end = Carbon::parse($row->end_date)->format('M Y');
                return $start === $end ? $start : "$start - $end";
            })
            ->addColumn('action', function ($row) {
                return view('admin.bills.partials.actions', compact('row'));
            });
    }

    public function query(Bill $model): QueryBuilder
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
            ->orderBy(0)
            ->buttons(['excel', 'csv', 'print', 'reset', 'reload']);
    }

    protected function getColumns(): array
    {
        return [
            ['data' => 'id', 'name' => 'id', 'title' => 'ID'],
            ['data' => 'customer', 'name' => 'customer.name', 'title' => 'Customer'],
            ['data' => 'billing_month', 'name' => 'start_date', 'title' => 'Bill Month'],
            ['data' => 'total_delivered_litres', 'name' => 'total_delivered_litres', 'title' => 'Delivered (L)'],
            ['data' => 'default_quantity', 'name' => 'default_quantity', 'title' => 'Daily Default'],
            ['data' => 'total_skipped', 'name' => 'total_skipped', 'title' => 'Skipped'],
            ['data' => 'total_extra_litres', 'name' => 'total_extra_litres', 'title' => 'Extra (L)'],
            ['data' => 'total_less_litres', 'name' => 'total_less_litres', 'title' => 'Less (L)'],
            ['data' => 'bill_amount', 'name' => 'bill_amount', 'title' => 'Bill Amount'],
            ['data' => 'previous_due', 'name' => 'previous_due', 'title' => 'Previous Due'],
            ['data' => 'total_payable', 'name' => 'total_payable', 'title' => 'Total Payable'],
            ['data' => 'billing_type', 'name' => 'billing_type', 'title' => 'Type'],
            ['data' => 'created_at', 'name' => 'created_at', 'title' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function getTableId(): string
    {
        return 'bill-table';
    }
}
