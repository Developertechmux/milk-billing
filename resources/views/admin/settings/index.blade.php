<x-app-layout>
    @push('page_css')
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    @endpush
    <div class="max-w-4xl mx-auto p-6">
        <div class="bg-white shadow-lg rounded-xl p-6">
            <div class="flex items-center mb-6">
                <i class="fas fa-cog text-blue-500 text-2xl mr-2"></i>
                <h1 class="text-2xl font-semibold text-gray-800">Site Settings</h1>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 text-sm">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6">
                @foreach ($settings as $setting)
                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div>
                                <div class="text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $setting->key)) }}
                                </div>
                                <div class="font-medium text-gray-800">{{ $setting->value }}</div>
                            </div>
                            <button @click="show = true"
                                class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                <i class="fas fa-edit mr-1"></i> Change
                            </button>
                        </div>

                        <!-- Modal -->
                        <div x-show="show" x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                            <div @click.away="show = false" class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                                <h2 class="text-xl font-semibold mb-4">
                                    <i class="fas fa-edit text-blue-500 mr-2"></i>
                                    Edit {{ ucfirst(str_replace('_', ' ', $setting->key)) }}
                                </h2>

                                <form action="{{ route('admin.settings.update') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-gray-700 font-medium mb-1">New Value</label>
                                        <input type="text" name="settings[{{ $setting->key }}]"
                                            value="{{ $setting->value }}"
                                            class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-400">
                                    </div>

                                    <div class="flex justify-end space-x-2">
                                        <button type="button" @click="show = false"
                                            class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 text-gray-700">
                                            Cancel
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white">
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    @push('page_scripts')
        <script>
            function openModal(settingKey) {
                window.dispatchEvent(new CustomEvent('open-modal', {
                    detail: settingKey
                }));
            }
        </script>
    @endpush
</x-app-layout>
