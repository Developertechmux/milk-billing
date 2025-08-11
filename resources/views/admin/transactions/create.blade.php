<x-app-layout>

   <div class="max-w-3xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Add New Transaction</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.transactions.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Date -->
        <div>
            <label class="block font-medium mb-1">Transaction Date</label>
            <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <!-- Voucher Type -->
        <div>
            <label class="block font-medium mb-1">Voucher Type</label>
            <select name="voucher_type" class="w-full border-gray-300 rounded p-2">
                <option value="sale" {{ old('voucher_type') == 'sale' ? 'selected' : '' }}>Sale</option>
                <option value="purchase" {{ old('voucher_type') == 'purchase' ? 'selected' : '' }}>Purchase</option>
                <option value="payment" {{ old('voucher_type') == 'payment' ? 'selected' : '' }}>Payment</option>
                <option value="receipt" {{ old('voucher_type') == 'receipt' ? 'selected' : '' }}>Receipt</option>
            </select>
        </div>

        <!-- Account -->
        <div>
            <label class="block font-medium mb-1">Account</label>
            <select name="account_id" class="w-full border-gray-300 rounded p-2">
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Amount -->
        <div>
            <label class="block font-medium mb-1">Amount</label>
            <input type="number" name="amount" step="0.01" value="{{ old('amount') }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <!-- Narration -->
        <div>
            <label class="block font-medium mb-1">Narration (optional)</label>
            <textarea name="narration" rows="3" class="w-full border-gray-300 rounded p-2">{{ old('narration') }}</textarea>
        </div>

        <!-- Submit -->
        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Save Transaction
            </button>
        </div>
    </form>
</div>
</x-app-layout>
