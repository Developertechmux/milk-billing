<x-app-layout>
    @push('page_css')
        <style>
            [x-cloak] { display: none; }
        </style>
    @endpush

    <div class="max-w-3xl mx-auto bg-white border shadow rounded-xl p-6"
        x-data="paymentForm()" x-cloak>
        
        <h2 class="text-xl font-semibold mb-6 border-b pb-2">💳 Add Payment</h2>

        <form action="{{ route('admin.payments.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Customer Selection --}}
            <div>
                <label class="block font-medium text-gray-700 mb-1">Customer</label>
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <input
                        type="text"
                        class="form-input w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200"
                        placeholder="Search customer..."
                        x-model="customerSearch"
                        @focus="open = true"
                    />

                    <ul class="absolute z-10 bg-white border rounded-md w-full mt-1 max-h-48 overflow-y-auto shadow"
                        x-show="open">
                        @foreach ($customers as $customer)
                            <template x-if="'{{ strtolower($customer->name) }}'.includes(customerSearch.toLowerCase())">
                                <li @click="selectCustomer('{{ $customer->id }}', '{{ $customer->name }}')"
                                    class="px-3 py-2 hover:bg-indigo-50 cursor-pointer text-sm text-gray-700">
                                    {{ $customer->name }}
                                </li>
                            </template>
                        @endforeach
                    </ul>
                </div>

                <input type="hidden" name="customer_id" :value="customerId">
            </div>

            {{-- Bill Dropdown --}}
            <div>
                <label class="block font-medium text-gray-700 mb-1">Bill</label>
                <select name="bill_id" x-model="selectedBill"
                        class="form-select w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                    <option value="">Select Bill</option>
                    <template x-for="bill in bills" :key="bill.id">
                        <option :value="bill.id"
                                x-text="'#' + bill.id + ' — ' + bill.start_date + ' to ' + bill.end_date + ' (Due: ₹' + bill.total_payable + ')'">
                        </option>
                    </template>
                </select>
            </div>

            {{-- Amount Fields --}}
            <template x-if="selectedBillDetails">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Total Payable</label>
                        <input type="text" :value="selectedBillDetails.total_payable.toFixed(2)"
                            class="form-input w-full bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Paid So Far</label>
                        <input type="text" :value="selectedBillDetails.paid_so_far.toFixed(2)"
                            class="form-input w-full bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Remaining After Payment</label>
                        <input type="text" :value="remaining"
                            class="form-input w-full bg-gray-100" readonly>
                    </div>
                </div>
            </template>

            {{-- Paid Amount --}}
            <div x-show="selectedBill">
                <label class="block text-sm text-gray-700 mb-1">Paid Amount</label>
                <input type="number" name="paid_amount" min="0" step="0.01"
                       class="form-input w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200"
                       x-model.number="paidAmount">
            </div>

            {{-- Note --}}
            <div>
                <label class="block text-sm text-gray-700 mb-1">Note (optional)</label>
                <textarea name="note" rows="2"
                          class="form-textarea w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200"
                          placeholder="e.g. Paid in cash or via bank..."></textarea>
            </div>

            {{-- Submit --}}
            <div>
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-md shadow">
                    Save Payment
                </button>
            </div>
        </form>
    </div>

    @push('page_scripts')
        <script>
       function paymentForm() {
    return {
        customerId: null,
        customerSearch: '',
        bills: [],
        selectedBill: null,
        paidAmount: 0,

        selectCustomer(id, name) {
            this.customerId = id;
            this.customerSearch = name;
            this.bills = [];
            this.selectedBill = null;
            this.paidAmount = 0;
            this.fetchBills(name);
        },

        fetchBills(customerName) {
            fetch('/admin/ajax/bills-by-customer/' + this.customerId)
                .then(res => res.json())
                .then(data => {
                    this.bills = data;

                    if (data.length === 0) {
                    Swal.fire({
                    icon: 'error',
                    title: 'No Bills Found',
                    text: `No bills found for ${customerName}`
                });
                        return;
                    }

                    const unpaid = data.find(b => b.total_payable > b.paid_so_far);
                    this.selectedBill = unpaid ? unpaid.id : '';
                });
        },

        get selectedBillDetails() {
            return this.bills.find(b => b.id == this.selectedBill);
        },

        get remaining() {
            const bill = this.selectedBillDetails;
            if (!bill) return 0;
            return (bill.total_payable - bill.paid_so_far - this.paidAmount).toFixed(2);
        }
    }
}
        </script>
    @endpush
</x-app-layout>
