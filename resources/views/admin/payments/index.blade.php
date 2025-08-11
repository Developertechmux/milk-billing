<x-app-layout>
    <div class="flex items-center justify-between py-4">
        <h1 class="text-3xl font-bold text-gray-800">Payments List</h1>
        <a href="{{ route('admin.payments.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150 ease-in-out">
            <i class="fas fa-plus mr-2"></i> Add payments
        </a>
    </div>

    <hr class="my-4 border-gray-300">

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="md:overflow-x-hidden overflow-x-auto">
            {!! $dataTable->table(
                ['class' => 'w-full table-auto border border-gray-200 rounded-md dataTable-Payments stripe hover'],
                true,
            ) !!}
        </div>
    </div>

    @push('page_scripts')
        {!! $dataTable->scripts() !!}
    @endpush
</x-app-layout>
