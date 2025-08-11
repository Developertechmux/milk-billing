<x-app-layout>
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __('Edit Customer') }}
    </h2>

    <div class="max-w-4xl mx-auto mt-6">
        <div class="bg-white shadow rounded-xl p-6">
            <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name <span
                                class="text-red-600">*</span></label>
                        <input type="text" name="name" id="name" required
                            value="{{ old('name', $customer->name) }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone <span
                                class="text-red-600">*</span></label>
                        <input type="text" name="phone" id="phone" required
                            value="{{ old('phone', $customer->phone) }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('phone')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-gray-700">WhatsApp <span
                                class="text-red-600">*</span></label>
                        <input type="text" name="whatsapp" id="whatsapp" required
                            value="{{ old('whatsapp', $customer->whatsapp) }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('whatsapp')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <input type="text" name="address" id="address"
                            value="{{ old('address', $customer->address) }}"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        @error('address')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Delivery Type -->
                    <div>
                        <label for="delivery_type" class="block text-sm font-medium text-gray-700">Delivery Type</label>
                        <select name="bill_type" id="delivery_type"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                            <option value="weekly"
                                {{ old('bill_type', $customer->bill_type) === 'weekly' ? 'selected' : '' }}>Weekly
                            </option>
                            <option value="monthly"
                                {{ old('bill_type', $customer->bill_type) === 'monthly' ? 'selected' : '' }}>Monthly
                            </option>
                        </select>
                        @error('bill_type')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="default_quantity" class="block text-sm font-medium text-gray-700">
                            Default Milk Quantity (Litres per day)
                        </label>
                        <input type="number" name="default_quantity" step="0.01" min="0"
                            value="{{ old('default_quantity', $customer->default_quantity) }}" placeholder="0"
                            class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                       </div>

                    <!-- Active -->
                    <div class="flex items-center space-x-3 mt-6">
                        <input type="checkbox" name="is_active" id="is_active" class="rounded text-primary-600"
                            {{ old('is_active', $customer->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="text-sm text-gray-700">Active Customer</label>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <a href="{{ route('admin.customers.index') }}"
                        class="mr-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-[#1E2939] text-white text-sm font-medium rounded-md hover:bg-primary-700 shadow">
                        Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
