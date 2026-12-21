@props(['action', 'pesan' => 'Data ini akan dihapus permanen.'])
<form method="POST" action="{{ $action }}" data-confirm="{{ $pesan }}" class="inline">
    @csrf @method('DELETE')
    <button class="btn-sm inline-flex items-center gap-1 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100" aria-label="Hapus"><i class="bi bi-trash"></i> Hapus</button>
</form>
