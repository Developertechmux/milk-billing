@if (isset($row) && isset($row->id))
    {{-- Edit Button --}}
    <a href="{{ route('admin.deliveries.edit', $row->id) }}"
        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md me-1 mb-1"
        title="Edit">
        <i class="fas fa-pen-to-square mr-1"></i>
    </a>

    {{-- Delete Button --}}
    <form action="{{ route('admin.deliveries.destroy', $row->id) }}" method="POST" class="inline-block"
        onsubmit="return confirm('Are you sure you want to delete this delivery?');">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-md me-1 mb-1"
            title="Delete">
            <i class="fas fa-trash mr-1"></i>
        </button>
    </form>

    {{-- Update Delivery Button --}}
    <button onclick="window.dispatchEvent(new CustomEvent('open-delivery', { detail: { id: {{ $row->id }} } }))"
        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-gray-600 hover:bg-cyan-700 rounded-md me-1 mb-1"
        title="Update Delivery">
        <i class="fas fa-rotate mr-1"></i>
    </button>

    {{-- Mark as Skipped Button --}}
    <a href="{{ route('admin.deliveries.markSkipped', [
        'customer' => $row->id,
        'is_delivered' => 'skipped',
        'date' => \Carbon\Carbon::today()->toDateString(),
        'litres' => 0,
    ]) }}"
        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-black bg-yellow-400 hover:bg-yellow-500 rounded-md me-1 mb-1"
        onclick="return confirm('Are you sure you want to mark this delivery as skipped?');" title="Mark as Skipped">
        <i class="fas fa-circle-xmark mr-1"></i>
    </a>
@else
    <span class="text-gray-500">No actions available</span>
@endif
