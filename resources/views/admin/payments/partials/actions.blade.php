<a href="{{ route('admin.payments.edit', $row->id) }}" class="btn btn-sm btn-primary" title="Edit">
    <i class="fas fa-edit"></i>
</a>
<form action="{{ route('admin.payments.destroy', $row->id) }}" method="POST" style="display:inline-block;"
    onsubmit="return confirm('Are you sure you want to delete this customer?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>
