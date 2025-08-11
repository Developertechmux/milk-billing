<x-app-layout>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Transactions</h1>
        <a href="{{ route('admin.transactions.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
            + Add Transaction
        </a>
    </div>

    <table class="w-full border border-gray-300 bg-white shadow-sm">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-4 py-2 text-left">Date</th>
                <th class="px-4 py-2 text-left">Voucher Type</th>
                <th class="px-4 py-2 text-left">Voucher No</th>
                <th class="px-4 py-2 text-left">Narration</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $t->transaction_date }}</td>
                <td class="px-4 py-2">{{ $t->voucher_type }}</td>
                <td class="px-4 py-2">{{ $t->voucher_no }}</td>
                <td class="px-4 py-2">{{ $t->narration }}</td>
                <td class="px-4 py-2 text-center">
                    <a href="{{ route('admin.transactions.edit', $t->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    |
                    <form action="{{ route('admin.transactions.destroy', $t->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Delete this transaction?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
