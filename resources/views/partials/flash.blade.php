@if (session('sukses') || session('error'))
    <div class="pointer-events-none fixed inset-x-0 top-20 z-[60] flex justify-center px-4" aria-live="polite">
        <div data-toast
             class="pointer-events-auto flex max-w-md items-start gap-3 rounded-2xl border px-4 py-3 text-sm shadow-xl transition duration-300
                    {{ session('error') ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
            <i class="bi {{ session('error') ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill' }} mt-0.5"></i>
            <p class="flex-1">{{ session('error') ?? session('sukses') }}</p>
            <button type="button" data-toast-close class="text-current/60 hover:text-current" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
@endif
