@props(['action', 'method' => 'POST', 'spoofMethod' => null, 'enctype' => null])

<form method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}" @if ($enctype) enctype="{{ $enctype }}" @endif {{ $attributes }}>
    @csrf
    @if ($spoofMethod ?? (strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST'))
        @method($spoofMethod ?? $method)
    @endif
    {{ $slot }}
</form>
