<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="bg-indigo-600 px-6 py-4 text-white">
                <h2 class="text-lg font-semibold">Milk Delivery Report (Pivot View)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-center border-collapse">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th
                                class="text-left px-4 py-3 font-medium text-gray-700 border-b border-gray-200 bg-gray-50">
                                Customer
                            </th>
                            @foreach ($dates as $date)
                                <th
                                    class="px-3 py-3 font-medium text-gray-700 border-b border-gray-200 bg-gray-50 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($date)->format('M d') }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pivotData as $row)
                            <tr class="even:bg-gray-50 hover:bg-gray-100">
                                <td
                                    class="text-left px-4 py-2 font-medium text-gray-800 border-b border-gray-200 whitespace-nowrap">
                                    {{ $row['name'] }}
                                </td>
                                @foreach ($dates as $date)
                                    <td class="px-3 py-2 border-b border-gray-200 whitespace-nowrap">
                                        @php $value = $row[$date]; @endphp
                                        @if ($value === 'Skipped')
                                            <span
                                                class="inline-block px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded">
                                                Skipped
                                            </span>
                                        @elseif ($value === '-')
                                            <span class="text-gray-400">–</span>
                                        @else
                                            <span class="text-green-600 font-semibold">{{ $value }} L</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
