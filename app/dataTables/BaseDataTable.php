<?php

namespace App\DataTables;

use Yajra\DataTables\Services\DataTable;

abstract class BaseDataTable extends DataTable
{
    // Put any shared DataTable logic you want here
    protected function getDefaultBuilder()
    {
        return $this->builder()
            ->setTableId($this->getTableId())
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0)
            ->buttons([
                [
                    'extend' => 'excel',
                    'text' => 'Export Excel',
                    'className' => 'bg-blue-500 text-white px-4 py-2 rounded mr-2',
                ],
                [
                    'extend' => 'csv',
                    'text' => 'Export CSV',
                    'className' => 'bg-teal-500 text-white px-4 py-2 rounded mr-2',
                ],
                [
                    'extend' => 'print',
                    'text' => 'Print',
                    'className' => 'bg-green-600 text-white px-4 py-2 rounded mr-2',
                ],
                [
                    'extend' => 'reset',
                    'text' => 'Reset',
                    'className' => 'bg-yellow-500 text-white px-4 py-2 rounded mr-2',
                ],
                [
                    'extend' => 'reload',
                    'text' => 'Reload',
                    'className' => 'bg-gray-600 text-white px-4 py-2 rounded',
                ],
            ]);
    }
}