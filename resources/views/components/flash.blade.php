@php
    $messages = [];
    foreach (['status', 'success', 'message'] as $key) {
        if (session($key)) {
            $messages[] = ['type' => 'success', 'text' => session($key)];
        }
    }
    if (session('error')) {
        $messages[] = ['type' => 'danger', 'text' => session('error')];
    }
    if (session('warning')) {
        $messages[] = ['type' => 'warning', 'text' => session('warning')];
    }
@endphp

<div class="space-y-3 mb-4" {{ $attributes }}>
    @foreach ($messages as $message)
        <div class="alert alert-{{ $message['type'] }}" role="alert">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 flex-shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            <div>{{ $message['text'] }}</div>
        </div>
    @endforeach

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger" role="alert">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 flex-shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            <div>
                <strong>Terjadi kesalahan.</strong>
                <ul class="mt-1 list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
