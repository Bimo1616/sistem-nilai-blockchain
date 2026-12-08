<a href="{{ $editRoute }}" class="btn btn-warning">
    Edit
</a>

<form action="{{ $deleteRoute }}"
      method="POST"
      style="display: inline-block;"
      onsubmit="return confirm('{{ $confirmMessage ?? 'Yakin ingin menghapus data ini?' }}')">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger">
        Hapus
    </button>
</form>