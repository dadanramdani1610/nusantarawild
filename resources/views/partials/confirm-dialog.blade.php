<dialog id="confirmDialog" class="m-auto w-[min(92vw,26rem)] rounded-2xl border-0 p-0 shadow-2xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">
    <div class="p-6">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-xl text-red-600"><i class="bi bi-exclamation-triangle"></i></div>
        <h3 class="text-center font-display text-lg font-bold" id="confirmTitle">Hapus data?</h3>
        <p class="mt-2 text-center text-sm text-gray-500" id="confirmText">Tindakan ini tidak bisa dibatalkan.</p>
        <div class="mt-6 flex gap-3">
            <button type="button" data-confirm-cancel class="btn-ghost flex-1 border border-gray-200">Batal</button>
            <button type="button" data-confirm-ok class="btn-danger flex-1">Ya, hapus</button>
        </div>
    </div>
</dialog>
