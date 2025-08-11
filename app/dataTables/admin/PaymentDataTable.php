<?php
    namespace App\DataTables\Admin;

    use App\Models\Payment;
    use Illuminate\Database\Eloquent\Builder as QueryBuilder;
    use Yajra\DataTables\Services\DataTable;
    use Carbon\Carbon;

    class PaymentDataTable extends DataTable
    {
        public function dataTable($query)
        {
            return datatables()
        ->eloquent($query)
        ->addColumn('customer', fn($row) => optional($row->customer)->name ?? 'N/A')
        ->addColumn('bill_month', fn($row) => optional($row->bill)?->start_date ? \Carbon\Carbon::parse($row->bill->start_date)->format('M Y') : 'N/A')
        ->addColumn('note', fn($row) => $row->note ?? '-')
        ->addColumn('created_at', fn($row) => $row->created_at->format('Y-m-d'))
        ->addColumn('action', function ($row) {
            return view('admin.payments.partials.actions', compact('row'));
        });
        }

        public function query(Payment $model): QueryBuilder
        {
            return $model->newQuery()->with(['customer','bill']);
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
        ['data' => 'bill_month', 'name' => 'bill.start_date', 'title' => 'Month'],
        ['data' => 'paid_amount', 'name' => 'paid_amount', 'title' => 'Paid Amount'],
        ['data' => 'remaining_amount', 'name' => 'remaining_amount', 'title' => 'Remaining'],
        ['data' => 'note', 'name' => 'note', 'title' => 'Note'],
        ['data' => 'created_at', 'name' => 'created_at', 'title' => 'Date'],
        ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
    ];
    }


        protected function getTableId(): string
        {
            return 'payment-table';
        }
    }
