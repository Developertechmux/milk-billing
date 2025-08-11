<x-app-layout>
    <div class="flex items-center justify-between py-4">
        <h1 class="text-3xl font-bold text-gray-800">Deliveries</h1>
        <a href="{{ route('admin.deliveries.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150 ease-in-out">
            <i class="fas fa-plus mr-2"></i> Add Deliveries
        </a>
    </div>

    <hr class="my-4 border-gray-300">

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="md:overflow-x-hidden overflow-x-auto">
            {!! $dataTable->table(
                ['class' => 'w-full table-auto border border-gray-200 rounded-md dataTable-Deliveries stripe hover'],
                true,
            ) !!}
        </div>
    </div>

    <div id="delivery-modal" x-data="deliveryModalHandler()" x-show="showModal" x-on:open-delivery.window="open($event.detail.id)"
        x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
        style="display: none;">
        <div @click.away="showModal = false" class="bg-white p-6 rounded-xl w-full max-w-md shadow-xl">
            <h2 class="text-lg font-semibold mb-4">Update Delivery</h2>

            <!-- Delivery Status -->
            <div class="space-y-2">
                <label class="block font-medium text-sm">Delivery Status:</label>
                <div class="flex items-center space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="extra" x-model="status" class="text-blue-600">
                        <span class="ml-2">Extra</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="less" x-model="status" class="text-yellow-600">
                        <span class="ml-2">Less</span>
                    </label>
                </div>
            </div>

            <!-- Litres Input (Shared for extra & less) -->
            <div class="mt-4" x-show="status === 'extra' || status === 'less'" x-cloak>
                <label class="block text-sm font-medium text-gray-700"
                    x-text="status === 'extra' ? 'Extra Litres' : 'Less Litres'"></label>
                <input type="number" min="0" step="0.1" x-model="litres"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Submit Button (Only once) -->
            <div class="mt-6 text-right">
                <button @click="submit()" x-show="(['extra', 'less'].includes(status) && litres)"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm" x-cloak>
                    Update
                </button>
            </div>




            @push('page_scripts')
                {!! $dataTable->scripts() !!}
                <script>
                    function deliveryModalHandler() {
                        return {
                            showModal: false,
                            status: '',
                            litres: '',
                            rowId: null,

                            open(id) {
                                this.rowId = id;
                                this.status = '';
                                this.litres = '';
                                this.showModal = true;
                            },

                            async submit() {
                                const payload = {
                                    status: this.status,
                                    litres: ['extra', 'less'].includes(this.status) ? this.litres : null,
                                };

                                try {
                                    const res = await fetch(`/admin/deliveries/${this.rowId}/update-status`, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify(payload),
                                    });

                                    const data = await res.json();

                                    if (res.ok) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: data.message || 'Delivery updated successfully!',
                                        }).then(() => {
                                            location.reload();
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: data.message || 'Update failed!',
                                        });
                                    }
                                } catch (err) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something went wrong!',
                                    });
                                    console.error(err);
                                }
                            }
                        }
                    }
                </script>
            @endpush

</x-app-layout>
