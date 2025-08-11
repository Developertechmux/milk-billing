<x-app-layout>
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __('Create Delivery') }}
    </h2>

    <div class="max-w-4xl mx-auto mt-6">
        <div class="bg-white shadow rounded-xl p-6">
            <form method="POST" action="{{ route('admin.deliveries.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer -->
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer <span
                                class="text-red-600">*</span></label>
                        <select name="customer_id" id="customer_id"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                            <option value="">Select Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700">Date <span
                                class="text-red-600">*</span></label>
                        <input type="date" name="date" id="date"
                            value="{{ old('date', now()->toDateString()) }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('date')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Litres -->
                    <div>
                        <label for="litres" class="block text-sm font-medium text-gray-700">Litres Delivered</label>
                        <input type="number" step="0.01" name="litres" id="litres" value="{{ old('litres') }}"
                            placeholder="Leave blank to use default"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('litres')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                            <option value="delivered" {{ old('status') === 'delivered' ? 'selected' : '' }}>Delivered
                            </option>
                            <option value="skipped" {{ old('status') === 'skipped' ? 'selected' : '' }}>Skipped
                            </option>
                            <option value="extra" {{ old('status') === 'extra' ? 'selected' : '' }}>Extra</option>
                        </select>
                        @error('status')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <a href="{{ route('admin.deliveries.index') }}"
                        class="mr-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-[#1E2939] text-white text-sm font-medium rounded-md hover:bg-primary-700 shadow">
                        Save Delivery
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
