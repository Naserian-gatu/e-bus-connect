<div class="actions">
    <a href="{{ url($base.'/'.$id.'/edit') }}" class="btn btn-dark btn-sm" title="Edit">
        @include('partials.icon', ['name' => 'edit'])<span class="sr-only">Edit</span>
    </a>
    <form method="POST" action="{{ url($base.'/'.$id) }}" style="margin:0" onsubmit="return confirm('Delete this record?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
            @include('partials.icon', ['name' => 'trash'])<span class="sr-only">Delete</span>
        </button>
    </form>
</div>
