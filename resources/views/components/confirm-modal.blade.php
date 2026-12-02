@props([
    'id',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin?',
    'confirmLabel' => 'Ya, lanjutkan',
    'cancelLabel' => 'Batal',
    'action' => null,
    'method' => 'POST',
    'variant' => 'danger',
])

<div class="modal-backdrop" id="{{ $id }}" hidden style="display:none" data-confirm-modal>
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
        <div class="modal-header">
            <div>
                <div class="modal-title" id="{{ $id }}-title">{{ $title }}</div>
                <div class="modal-subtitle">{{ $message }}</div>
            </div>
            <button type="button" class="modal-close" data-dialog-close="{{ $id }}" aria-label="Tutup">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="modal-body">
            {{ $slot }}
        </div>

        <div class="modal-footer">
            <x-button variant="outline" type="button" data-dialog-close="{{ $id }}">{{ $cancelLabel }}</x-button>

            @if ($action)
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method($method)
                    <x-button :variant="$variant" type="submit">{{ $confirmLabel }}</x-button>
                </form>
            @else
                <x-button :variant="$variant" type="button" data-dialog-close="{{ $id }}">{{ $confirmLabel }}</x-button>
            @endif
        </div>
    </div>
</div>
